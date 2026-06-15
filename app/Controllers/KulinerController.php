<?php

namespace App\Controllers;

use App\Models\KulinerModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\KulinerPhotoModel;
use App\Models\KulinerTagModel;
use App\Models\ClosureReportModel; // <-- Ditambahkan agar bisa memproses data laporan tutup

class KulinerController extends BaseController
{
    protected $kulinerModel;
    protected $categoryModel;
    protected $tagModel;
    protected $photoModel;
    protected $kulinerTagModel;
    protected $closureModel; // <-- Daftarkan property baru

    public function __construct()
    {
        $this->kulinerModel    = new KulinerModel();
        $this->categoryModel   = new CategoryModel();
        $this->tagModel        = new TagModel();
        $this->photoModel      = new KulinerPhotoModel();
        $this->kulinerTagModel = new KulinerTagModel();
        $this->closureModel    = new ClosureReportModel(); // <-- Inisialisasi model laporan tutup
        helper(['url', 'form', 'text']);
    }

    /**
     * Menampilkan halaman detail kuliner (Tempat pop-up berada)
     * Pastikan routing kamu mengarah ke fungsi detail ini untuk melihat kuliner!
     */
    public function detail($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            return redirect()->to(site_url('/'))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        $data['kuliner']    = $kuliner;
        $data['categories'] = $this->categoryModel->find($kuliner['category_id']);
        $data['photos']     = $this->photoModel->where('kuliner_id', $id)->findAll();
        
        // KUNCI UTAMA: Hanya mengambil laporan penutupan yang statusnya MASIH PENDING.
        // Jika admin sudah klik "Accept" (status berubah jadi approved), query ini menghasilkan NULL,
        // sehingga pop-up merah otomatis hilang di halaman depan!
        $data['closure_report'] = $this->closureModel->where('kuliner_id', $id)
                                                     ->where('status', 'pending')
                                                     ->first();

        return view('pengunjung/kuliner/detail', $data); // Sesuaikan dengan path view detail kamu
    }

    public function create()
    {
        $data['categories'] = $this->categoryModel->findAll();
        $data['tags']       = $this->tagModel->findAll();
        
        $role = session()->get('role');
        if ($role == 'admin') {
            return view('admin/kuliner/create', $data);
        }
        return view('contributor/kuliner/create', $data);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[150]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'address'     => 'required|min_length[10]',
            'latitude'    => 'required|decimal',
            'longitude'   => 'required|decimal'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('id');
        $role   = session()->get('role');
        $status = ($role == 'admin') ? 'approved' : 'pending';

        // Save kuliner
        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true) . '-' . time();

        $kulinerData = [
            'user_id'               => $userId,
            'category_id'           => $this->request->getPost('category_id'),
            'name'                  => $name,
            'slug'                  => $slug,
            'address'               => $this->request->getPost('address'),
            'description'           => $this->request->getPost('description'),
            'latitude'              => $this->request->getPost('latitude'),
            'longitude'             => $this->request->getPost('longitude'),
            'average_rating'        => 0.0,
            'review_count'          => 0,
            'status'                => $status,
            'is_permanently_closed' => 0
        ];

        if ($role == 'admin') {
            $kulinerData['approved_by'] = $userId;
            $kulinerData['approved_at'] = date('Y-m-d H:i:s');
        }

        $this->kulinerModel->insert($kulinerData);
        $kulinerId = $this->kulinerModel->getInsertID();

        // Process tags
        $selectedTags = $this->request->getPost('tags') ?? [];
        foreach ($selectedTags as $tagId) {
            $this->kulinerTagModel->insert([
                'kuliner_id' => $kulinerId,
                'tag_id'     => $tagId
            ]);
        }

        // Process photo uploads (Max 3)
        $files = $this->request->getFiles();
        if (isset($files['photos'])) {
            $photosUploaded = 0;
            foreach ($files['photos'] as $file) {
                if ($file->isValid() && !$file->hasMoved() && $photosUploaded < 3) {
                    $savedPath = $this->processPhotoUpload($file);
                    
                    $this->photoModel->insert([
                        'kuliner_id' => $kulinerId,
                        'path'       => $savedPath
                    ]);
                    $photosUploaded++;
                }
            }
        }

        $redirectUrl = ($role == 'admin') ? 'admin/kuliner' : 'contributor/kuliner';
        return redirect()->to(site_url($redirectUrl))->with('success', 'Tempat kuliner berhasil diajukan.');
    }

    public function edit($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            $redirectUrl = (session()->get('role') == 'admin') ? 'admin/kuliner' : 'contributor/kuliner';
            return redirect()->to(site_url($redirectUrl))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        // Check ownership (contributor must own it)
        $role   = session()->get('role');
        $userId = session()->get('id');
        if ($role !== 'admin' && $kuliner['user_id'] != $userId) {
            return redirect()->to(site_url('contributor/kuliner'))->with('error', 'Anda tidak memiliki hak untuk mengedit kuliner ini.');
        }

        $data['categories'] = $this->categoryModel->findAll();
        $data['tags']       = $this->tagModel->findAll();

        // Get currently selected tags
        $kulinerTags = $this->kulinerTagModel->where('kuliner_id', $id)->findAll();
        $kuliner['tags'] = array_column($kulinerTags, 'tag_id');

        // Get currently uploaded photos
        $kuliner['photos'] = $this->photoModel->where('kuliner_id', $id)->findAll();

        $data['kuliner'] = $kuliner;

        if ($role == 'admin') {
            return view('admin/kuliner/edit', $data);
        }
        return view('contributor/kuliner/edit', $data);
    }

    public function update($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            $redirectUrl = (session()->get('role') == 'admin') ? 'admin/kuliner' : 'contributor/kuliner';
            return redirect()->to(site_url($redirectUrl))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        // Check ownership
        $role   = session()->get('role');
        $userId = session()->get('id');
        if ($role !== 'admin' && $kuliner['user_id'] != $userId) {
            return redirect()->to(site_url('contributor/kuliner'))->with('error', 'Akses ditolak.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[150]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'address'     => 'required|min_length[10]',
            'latitude'    => 'required|decimal',
            'longitude'   => 'required|decimal'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update basic info
        $name = $this->request->getPost('name');
        $updateData = [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $name,
            'address'     => $this->request->getPost('address'),
            'description' => $this->request->getPost('description'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude')
        ];

        // Admin fields
        if ($role == 'admin') {
            $updateData['status']                = $this->request->getPost('status');
            $updateData['is_permanently_closed'] = $this->request->getPost('is_permanently_closed');
        }

        $this->kulinerModel->update($id, $updateData);

        // Delete checked existing photos
        $photosToDelete = $this->request->getPost('delete_photos') ?? [];
        foreach ($photosToDelete as $photoId) {
            $photo = $this->photoModel->find($photoId);
            if ($photo && $photo['kuliner_id'] == $id) {
                // Delete physical file
                $filePath = ROOTPATH . 'public/' . $photo['path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $this->photoModel->delete($photoId);
            }
        }

        // Upload new photos (max 3 total)
        $currentPhotosCount = $this->photoModel->where('kuliner_id', $id)->countAllResults();
        $files = $this->request->getFiles();
        if (isset($files['photos'])) {
            $allowedUploads = 3 - $currentPhotosCount;
            $uploaded = 0;
            foreach ($files['photos'] as $file) {
                if ($file->isValid() && !$file->hasMoved() && $uploaded < $allowedUploads) {
                    $savedPath = $this->processPhotoUpload($file);
                    
                    $this->photoModel->insert([
                        'kuliner_id' => $id,
                        'path'       => $savedPath
                    ]);
                    $uploaded++;
                }
            }
        }

        // Update tag relations (delete old, insert new)
        $this->kulinerTagModel->where('kuliner_id', $id)->delete();
        $selectedTags = $this->request->getPost('tags') ?? [];
        foreach ($selectedTags as $tagId) {
            $this->kulinerTagModel->insert([
                'kuliner_id' => $id,
                'tag_id'     => $tagId
            ]);
        }

        $redirectUrl = ($role == 'admin') ? 'admin/kuliner' : 'contributor/kuliner';
        return redirect()->to(site_url($redirectUrl))->with('success', 'Data tempat kuliner berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kuliner = $this->kulinerModel->find($id);
        if (!$kuliner) {
            $redirectUrl = (session()->get('role') == 'admin') ? 'admin/kuliner' : 'contributor/kuliner';
            return redirect()->to(site_url($redirectUrl))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        // Check ownership
        $role   = session()->get('role');
        $userId = session()->get('id');
        if ($role !== 'admin' && $kuliner['user_id'] != $userId) {
            return redirect()->to(site_url('contributor/kuliner'))->with('error', 'Akses ditolak.');
        }

        $this->kulinerModel->delete($id);

        $redirectUrl = ($role == 'admin') ? 'admin/kuliner' : 'contributor/kuliner';
        return redirect()->to(site_url($redirectUrl))->with('success', 'Data tempat kuliner berhasil dihapus.');
    }

    private function processPhotoUpload($file)
    {
        $uploadDir = ROOTPATH . 'public/uploads/kuliner';
        $thumbDir  = ROOTPATH . 'public/uploads/kuliner/thumbnails';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $originalFilePath = $uploadDir . '/' . $newName;
        $imageService = \Config\Services::image();

        try {
            $imageService->withFile($originalFilePath)
                         ->resize(800, 800, true, 'auto')
                         ->save($originalFilePath);

            $thumbnailPath = $thumbDir . '/' . $newName;
            $imageService->withFile($originalFilePath)
                         ->fit(150, 150, 'center')
                         ->save($thumbnailPath);
        } catch (\Exception $e) {
            log_message('error', 'Image processing failed: ' . $e->getMessage());
        }

        return 'uploads/kuliner/' . $newName;
    }
}
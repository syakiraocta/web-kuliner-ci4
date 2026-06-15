<?php

namespace App\Controllers;

use App\Models\ClosureReportModel;
use App\Models\KulinerModel;

class ClosureReportController extends BaseController
{
    protected $closureReportModel;
    protected $kulinerModel;

    public function __construct()
    {
        $this->closureReportModel = new ClosureReportModel();
        $this->kulinerModel        = new KulinerModel();
        helper(['url', 'form']);
    }

    public function create()
    {
        $kulinerId = $this->request->getGet('kuliner_id');
        
        if ($kulinerId) {
            $kuliner = $this->kulinerModel->find($kulinerId);
            if (!$kuliner) {
                return redirect()->to(site_url('contributor/kuliner'))->with('error', 'Tempat kuliner tidak ditemukan.');
            }
            $data['kuliner'] = $kuliner;
        } else {
            $data['kuliner'] = null;
            $data['kuliners'] = $this->kulinerModel->where('status', 'approved')->findAll();
        }

        return view('contributor/closure_reports/create', $data);
    }

    public function store()
    {
        $rules = [
            'kuliner_id' => 'required|is_not_unique[kuliner.id]',
            'reason'     => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kulinerId = $this->request->getPost('kuliner_id');
        $userId    = session()->get('id');

        // Check if report already exists for this spot
        $existing = $this->closureReportModel->where('kuliner_id', $kulinerId)
                                             ->where('status', 'pending')
                                             ->first();

        if ($existing) {
            return redirect()->to(site_url('contributor/kuliner'))->with('error', 'Laporan penutupan untuk tempat kuliner ini sudah diajukan sebelumnya dan sedang diproses.');
        }

        // Upload proof photo
        $proofPhotoPath = null;
        $file = $this->request->getFile('proof_photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/proofs', $newName);
            $proofPhotoPath = 'uploads/proofs/' . $newName;
        }

        $this->closureReportModel->insert([
            'user_id'     => $userId,
            'kuliner_id'  => $kulinerId,
            'reason'      => $this->request->getPost('reason'),
            'proof_photo' => $proofPhotoPath,
            'status'      => 'pending'
        ]);

        return redirect()->to(site_url('contributor/kuliner'))->with('success', 'Laporan penutupan berhasil dikirim ke administrator untuk divalidasi.');
    }
}

<?php

namespace App\Controllers;

use App\Models\ReviewModel;
use App\Models\KulinerModel;

class ReviewController extends BaseController
{
    protected $reviewModel;
    protected $kulinerModel;

    public function __construct()
    {
        $this->reviewModel  = new ReviewModel();
        $this->kulinerModel = new KulinerModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $userId = session()->get('id');
        $reviews = $this->reviewModel->getDetailed(null, $userId);
        
        $data['reviews'] = $reviews;
        return view('contributor/reviews/index', $data);
    }

    public function save($kulinerId)
    {
        $rules = [
            'rating_value' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'comment'      => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Rating wajib diisi dan komentar minimal 5 karakter.');
        }

        $userId = session()->get('id');
        $role   = session()->get('role');

        if ($role !== 'kontributor') {
            return redirect()->back()->with('error', 'Hanya akun Kontributor yang diperbolehkan menulis ulasan.');
        }

        // Check if user already reviewed this kuliner
        $existing = $this->reviewModel->where('user_id', $userId)
                                     ->where('kuliner_id', $kulinerId)
                                     ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk tempat kuliner ini sebelumnya.');
        }

        $this->reviewModel->insert([
            'user_id'    => $userId,
            'kuliner_id' => $kulinerId,
            'rating'     => $this->request->getPost('rating_value'),
            'comment'    => $this->request->getPost('comment')
        ]);

        // Recalculate average rating & review count
        $this->recalculateRating($kulinerId);

        return redirect()->back()->with('success', 'Ulasan Anda berhasil dikirim.');
    }

    public function edit($id)
    {
        $review = $this->reviewModel->getDetailed($id);
        if (!$review) {
            return redirect()->to(site_url('contributor/reviews'))->with('error', 'Ulasan tidak ditemukan.');
        }

        // Check ownership
        $userId = session()->get('id');
        if ($review['user_id'] != $userId) {
            return redirect()->to(site_url('contributor/reviews'))->with('error', 'Akses ditolak.');
        }

        // Verify 24 hour edit window
        $createdTime = strtotime($review['created_at']);
        $currentTime = time();
        if (($currentTime - $createdTime) / 3600 > 24) {
            return redirect()->to(site_url('contributor/reviews'))->with('error', 'Maaf, batas waktu edit ulasan (24 jam) telah habis.');
        }

        $data['review'] = $review;
        return view('contributor/reviews/edit', $data);
    }

    public function update($id)
    {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            return redirect()->to(site_url('contributor/reviews'))->with('error', 'Ulasan tidak ditemukan.');
        }

        // Check ownership
        $userId = session()->get('id');
        if ($review['user_id'] != $userId) {
            return redirect()->to(site_url('contributor/reviews'))->with('error', 'Akses ditolak.');
        }

        // Verify 24 hour edit window
        $createdTime = strtotime($review['created_at']);
        $currentTime = time();
        if (($currentTime - $createdTime) / 3600 > 24) {
            return redirect()->to(site_url('contributor/reviews'))->with('error', 'Maaf, batas waktu edit ulasan (24 jam) telah habis.');
        }

        $rules = [
            'rating_value' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'comment'      => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->reviewModel->update($id, [
            'rating'  => $this->request->getPost('rating_value'),
            'comment' => $this->request->getPost('comment')
        ]);

        // Recalculate average rating & review count
        $this->recalculateRating($review['kuliner_id']);

        return redirect()->to(site_url('contributor/reviews'))->with('success', 'Ulasan berhasil diperbarui.');
    }

    private function recalculateRating($kulinerId)
    {
        $allReviews = $this->reviewModel->where('kuliner_id', $kulinerId)->findAll();
        $totalRating = 0;
        $count = count($allReviews);

        if ($count > 0) {
            foreach ($allReviews as $r) {
                $totalRating += $r['rating'];
            }
            $avgRating = $totalRating / $count;
        } else {
            $avgRating = 0.0;
        }

        $this->kulinerModel->update($kulinerId, [
            'average_rating' => $avgRating,
            'review_count'   => $count
        ]);
    }
}

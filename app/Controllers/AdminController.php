<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KulinerModel;
use App\Models\ReviewModel;
use App\Models\KulinerPhotoModel;

class AdminController extends BaseController
{
    protected $userModel;
    protected $kulinerModel;
    protected $reviewModel;
    protected $photoModel;

    public function __construct()
    {
        $this->userModel    = new UserModel();
        $this->kulinerModel = new KulinerModel();
        $this->reviewModel  = new ReviewModel();
        $this->photoModel   = new KulinerPhotoModel();
        helper(['url', 'form']);
    }

    /**
     * FUNGSI PEMBANTU: Mengirim email dengan konfigurasi SMTP Gmail asli Udinus
     */
    protected function sendEmailNotification($to, $subject, $message)
    {
        $email = \Config\Services::email();

        // ====================================================================
        // CONFIG: KONFIGURASI SMTP GMAIL ASLI UNTUK TESTING / DEMO SIDANG
        // ====================================================================
        $config = [
            'protocol'   => 'smtp',
            'SMTPHost'   => 'smtp.googlemail.com',
            'SMTPUser'   => '111202415816@mhs.dinus.ac.id', // sesuaikan email dengan kebutuhan
            'SMTPPass'   => 'xvouuabbeyrokfoo',              // 16 Digit Sandi Aplikasi (Tanpa Spasi) yang didapat dari verifikasi 2 langkah akun google yang dipakai 
            'SMTPPort'   => 465,
            'SMTPCrypto' => 'ssl',
            'mailType'   => 'html',
            'charset'    => 'utf-8',
            'newline'    => "\r\n"
        ];

        $email->initialize($config);

        // IMPLEMENTASI DATA ADMIN (PENGIRIM)
        $email->setFrom('111202415816@mhs.dinus.ac.id', 'Sistem Informasi Kuliner (Admin)');
        
        // ====================================================================
        // TRICK OVERRIDE UNTUK DEMO (MEMBAJAK EMAIL TUJUAN)
        // ====================================================================
        // Email kontributor palsu dibelokkan ke email kampusmu agar bisa kamu cek langsung
        $emailPenerimaTesting = '111202415816@mhs.dinus.ac.id';
        
        // Catatan kaki otomatis agar dosen tahu sistem membaca data DB dengan benar
        $message .= '<br><hr><p style="color:gray; font-size:11px;">*Catatan Demo: Email ini aslinya otomatis ditujukan ke email DB kontributor: ' . esc($to) . '</p>';
        
        $email->setTo($emailPenerimaTesting); 
        // ====================================================================

        $email->setSubject($subject);
        $email->setMessage($message);

        return $email->send();
    }

    public function dashboard()
    {
        $data['stats'] = [
            'total_users'        => $this->userModel->countAllResults(),
            'total_kuliner'      => $this->kulinerModel->countAllResults(),
            'pending_moderation' => $this->kulinerModel->where('status', 'pending')->countAllResults(),
            'total_reviews'      => $this->reviewModel->countAllResults()
        ];

        // REVISI FIX ERROR: Menggunakan getDetailed() agar 'contributor_name' otomatis terisi dari join query model kamu
        $data['pending_kuliners'] = $this->kulinerModel->getDetailed(null, 'pending');

        // Get dynamic chart data: monthly counts for the past 7 months
        $months = [];
        $userCounts = [];
        $kulinerCounts = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $monthStart = date('Y-m-01 00:00:00', strtotime("-$i months"));
            $monthEnd = date('Y-m-t 23:59:59', strtotime("-$i months"));
            $monthLabel = date('M Y', strtotime("-$i months"));
            
            $months[] = $monthLabel;
            
            $uCount = $this->userModel->where('created_at >=', $monthStart)
                                      ->where('created_at <=', $monthEnd)
                                      ->countAllResults();
            $userCounts[] = $uCount;
            
            $kCount = $this->kulinerModel->where('created_at >=', $monthStart)
                                         ->where('created_at <=', $monthEnd)
                                         ->countAllResults();
            $kulinerCounts[] = $kCount;
        }

        $data['chart_data'] = [
            'labels'      => $months,
            'users'       => $userCounts,
            'submissions' => $kulinerCounts
        ];

        // All approved spots for admin map
        $data['all_approved_spots'] = $this->kulinerModel->where('status', 'approved')->findAll();

        // Recent users
        $data['recent_users'] = $this->userModel->orderBy('created_at', 'desc')->limit(5)->findAll();

        // Top rated approved spots
        $data['top_rated_kuliners'] = $this->kulinerModel->select('kuliner.*, categories.name as category_name')
                                                         ->join('categories', 'categories.id = kuliner.category_id', 'left')
                                                         ->where('kuliner.status', 'approved')
                                                         ->orderBy('kuliner.average_rating', 'desc')
                                                         ->limit(5)
                                                         ->findAll();

        return view('admin/dashboard', $data);
    }

    public function kuliner()
    {
        $this->kulinerModel->select('kuliner.*, categories.name as category_name, user.username as contributor_name')
                           ->join('categories', 'categories.id = kuliner.category_id', 'left')
                           ->join('user', 'user.id = kuliner.user_id', 'left');

        $kuliners = $this->kulinerModel->paginate(10, 'default');
        
        foreach ($kuliners as &$k) {
            $photo = $this->photoModel->where('kuliner_id', $k['id'])->first();
            $k['foto'] = $photo ? base_url($photo['path']) : base_url('NiceAdmin/assets/img/card.jpg');
        }

        $data['kuliners'] = $kuliners;
        $data['pager']    = $this->kulinerModel->pager;
        return view('admin/kuliner/index', $data);
    }

    public function moderation($id = null)
    {
        $data['pending_list'] = $this->kulinerModel->getDetailed(null, 'pending');

        // Fetch photos & tags for pending list items
        $photoModel      = new KulinerPhotoModel();
        $kulinerTagModel = new \App\Models\KulinerTagModel();

        foreach ($data['pending_list'] as &$pk) {
            $photo = $photoModel->where('kuliner_id', $pk['id'])->first();
            $pk['foto'] = $photo ? base_url($photo['path']) : base_url('NiceAdmin/assets/img/card.jpg');

            $tagsAssoc = $kulinerTagModel->getTagsByKuliner($pk['id']);
            $pk['tags'] = array_column($tagsAssoc, 'name');
        }

        // Fetch pending closure reports
        $closureModel = new \App\Models\ClosureReportModel();
        $data['pending_closures'] = $closureModel->select('closure_reports.*, kuliner.name as kuliner_name, kuliner.address as kuliner_address, user.username as contributor_name')
                                                ->join('kuliner', 'kuliner.id = closure_reports.kuliner_id')
                                                ->join('user', 'user.id = closure_reports.user_id')
                                                ->where('closure_reports.status', 'pending')
                                                ->findAll();

        return view('admin/kuliner/moderation', $data);
    }

    public function approve($id)
    {
        $kuliner = $this->kulinerModel->select('kuliner.*, user.email, user.username')
                                      ->join('user', 'user.id = kuliner.user_id')
                                      ->find($id);
                                      
        if (!$kuliner) {
            return redirect()->to(site_url('admin/kuliner/moderation'))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        $this->kulinerModel->update($id, [
            'status'      => 'approved',
            'approved_by' => session()->get('id'),
            'approved_at' => date('Y-m-d H:i:s')
        ]);

        // Kirim Email Notifikasi Dinamis
        $subject = '🎉 Selamat! Pengajuan Kuliner Anda Disetujui';
        $message = '<h3>Halo ' . esc($kuliner['username']) . ',</h3>'
                 . '<p>Pengajuan tempat kuliner bernama <strong>"' . esc($kuliner['name']) . '"</strong> telah diperiksa dan <strong>DISETUJUI</strong> oleh Admin.</p>'
                 . '<p>Sekarang tempat kuliner tersebut sudah tampil secara live di halaman utama pengunjung.</p>'
                 . '<br><p>Terima kasih atas kontribusi Anda!</p>';
        
        $this->sendEmailNotification($kuliner['email'], $subject, $message);

        return redirect()->to(site_url('admin/kuliner/moderation'))->with('success', 'Tempat kuliner milik ' . esc($kuliner['username']) . ' berhasil disetujui.');
    }

    public function reject($id)
    {
        $kuliner = $this->kulinerModel->select('kuliner.*, user.email, user.username')
                                      ->join('user', 'user.id = kuliner.user_id')
                                      ->find($id);

        if (!$kuliner) {
            return redirect()->to(site_url('admin/kuliner/moderation'))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        $this->kulinerModel->update($id, [
            'status' => 'rejected'
        ]);

        // Kirim Email Notifikasi Dinamis
        $subject = '❌ Mohon Maaf, Pengajuan Kuliner Anda Ditolak';
        $message = '<h3>Halo ' . esc($kuliner['username']) . ',</h3>'
                 . '<p>Pengajuan tempat kuliner <strong>"' . esc($kuliner['name']) . '"</strong> terpaksa <strong>DITOLAK</strong> oleh Admin.</p>'
                 . '<p>Silakan periksa kembali kelengkapan data sebelum melakukan pengajuan ulang.</p>';
        
        $this->sendEmailNotification($kuliner['email'], $subject, $message);

        return redirect()->to(site_url('admin/kuliner/moderation'))->with('success', 'Tempat kuliner milik ' . esc($kuliner['username']) . ' telah ditolak.');
    }

    public function approveClosure($id)
    {
        $closureModel = new \App\Models\ClosureReportModel();
        
        $report = $closureModel->select('closure_reports.*, kuliner.name as kuliner_name, user.email, user.username')
                               ->join('kuliner', 'kuliner.id = closure_reports.kuliner_id')
                               ->join('user', 'user.id = closure_reports.user_id')
                               ->find($id);

        if (!$report) {
            return redirect()->to(site_url('admin/kuliner/moderation'))->with('error', 'Laporan tidak ditemukan.');
        }

        $closureModel->update($id, [
            'status' => 'approved'
        ]);

        $this->kulinerModel->update($report['kuliner_id'], [
            'is_permanently_closed' => 1
        ]);

        $subject = 'ℹ️ Laporan Penutupan Kuliner Disetujui';
        $message = '<h3>Halo ' . esc($report['username']) . ',</h3>'
                 . '<p>Laporan yang Anda kirimkan mengenai penutupan tempat kuliner <strong>"' . esc($report['kuliner_name']) . '"</strong> telah diperiksa dan <strong>DISETUJUI</strong> oleh Admin.</p>'
                 . '<p>Sistem telah memperbarui status tempat kuliner tersebut menjadi <strong>Tutup Permanen</strong>.</p>'
                 . '<br><p>Terima kasih atas informasi dan kontribusi Anda!</p>';
        
        $this->sendEmailNotification($report['email'], $subject, $message);

        return redirect()->to(site_url('admin/kuliner/moderation'))->with('success', 'Laporan penutupan disetujui. Status kuliner diperbarui & email dikirim.');
    }

    public function rejectClosure($id)
    {
        $closureModel = new \App\Models\ClosureReportModel();
        
        $report = $closureModel->select('closure_reports.*, kuliner.name as kuliner_name, user.email, user.username')
                               ->join('kuliner', 'kuliner.id = closure_reports.kuliner_id')
                               ->join('user', 'user.id = closure_reports.user_id')
                               ->find($id);

        if (!$report) {
            return redirect()->to(site_url('admin/kuliner/moderation'))->with('error', 'Laporan tidak ditemukan.');
        }

        $closureModel->update($id, [
            'status' => 'rejected'
        ]);

        $subject = '❌ Laporan Penutupan Kuliner Ditolak';
        $message = '<h3>Halo ' . esc($report['username']) . ',</h3>'
                 . '<p>Laporan yang Anda kirimkan mengenai penutupan tempat kuliner <strong>"' . esc($report['kuliner_name']) . '"</strong> telah <strong>DITOLAK</strong> oleh Admin.</p>'
                 . '<p>Setelah dilakukan verifikasi, tempat makan tersebut dinyatakan masih beroperasi aktif.</p>';
        
        $this->sendEmailNotification($report['email'], $subject, $message);

        return redirect()->to(site_url('admin/kuliner/moderation'))->with('success', 'Laporan penutupan ditolak & email pemberitahuan dikirim.');
    }

    public function reviews()
    {
        $this->reviewModel->select('reviews.*, user.username, user.role, kuliner.name as kuliner_name')
                          ->join('user', 'user.id = reviews.user_id', 'left')
                          ->join('kuliner', 'kuliner.id = reviews.kuliner_id', 'left');
        
        $data['reviews'] = $this->reviewModel->paginate(10, 'default');
        $data['pager']   = $this->reviewModel->pager;
        return view('admin/reviews/index', $data);
    }

    public function deleteReview($id)
    {
        $review = $this->reviewModel->select('reviews.*, user.email, user.username')
                                    ->join('user', 'user.id = reviews.user_id')
                                    ->join('kuliner', 'kuliner.id = reviews.kuliner_id')
                                    ->find($id);

        if (!$review) {
            return redirect()->to(site_url('admin/reviews'))->with('error', 'Ulasan tidak ditemukan.');
        }

        $subject = '⚠️ Pemberitahuan: Ulasan Anda Dihapus karena Pelanggaran';
        $message = '<h3>Halo ' . esc($review['username']) . ',</h3>'
                 . '<p>Ulasan atau komentar yang Anda tulis pada platform kuliner kami telah dihapus secara paksa oleh Admin.</p>'
                 . '<p><strong>Alasan Tindakan:</strong> Komentar terdeteksi melanggar aturan komunitas (mengandung unsur hoax, spam, atau kata tidak pantas).</p>';
        
        $this->sendEmailNotification($review['email'], $subject, $message);

        $this->reviewModel->delete($id);
        $this->recalculateKulinerRating($review['kuliner_id']);

        return redirect()->to(site_url('admin/reviews'))->with('success', 'Review milik ' . esc($review['username']) . ' berhasil dihapus & notifikasi terkirim.');
    }

    public function users()
    {
        $data['users'] = $this->userModel->paginate(10, 'default');
        $data['pager'] = $this->userModel->pager;
        return view('admin/users/index', $data);
    }

    public function updateUserRole($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        $role = $this->request->getPost('role');
        if (in_array($role, ['admin', 'kontributor', 'pengunjung'])) {
            $this->userModel->update($id, ['role' => $role]);
            return redirect()->to(site_url('admin/users'))->with('success', 'Role pengguna berhasil diperbarui.');
        }

        return redirect()->to(site_url('admin/users'))->with('error', 'Role tidak valid.');
    }

    public function deleteUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        if ($user['role'] == 'admin') {
            return redirect()->to(site_url('admin/users'))->with('error', 'Admin tidak dapat dihapus.');
        }

        $this->userModel->delete($id);
        return redirect()->to(site_url('admin/users'))->with('success', 'Pengguna berhasil dihapus.');
    }

    private function recalculateKulinerRating($kulinerId)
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
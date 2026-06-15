<?php

namespace App\Controllers;

use App\Models\KulinerModel;
use App\Models\ReviewModel;
use App\Models\FavoriteModel;
use App\Models\CategoryModel;
use App\Models\KulinerPhotoModel;

class ContributorController extends BaseController
{
    protected $kulinerModel;
    protected $reviewModel;
    protected $favoriteModel;
    protected $categoryModel;
    protected $photoModel;

    public function __construct()
    {
        $this->kulinerModel  = new KulinerModel();
        $this->reviewModel   = new ReviewModel();
        $this->favoriteModel = new FavoriteModel();
        $this->categoryModel = new CategoryModel();
        $this->photoModel    = new KulinerPhotoModel();
    }

    public function index()
    {
        $userId = session()->get('id');

        // Statistics
        $totalSubmissions = $this->kulinerModel->where('user_id', $userId)->countAllResults();
        $approvedCount    = $this->kulinerModel->where('user_id', $userId)->where('status', 'approved')->countAllResults();
        $pendingCount     = $this->kulinerModel->where('user_id', $userId)->where('status', 'pending')->countAllResults();
        $rejectedCount    = $this->kulinerModel->where('user_id', $userId)->where('status', 'rejected')->countAllResults();
        $totalReviews     = $this->reviewModel->where('user_id', $userId)->countAllResults();
        $favoritesCount   = $this->favoriteModel->where('user_id', $userId)->countAllResults();

        $data['stats'] = [
            'total_submissions' => $totalSubmissions,
            'approved_count'    => $approvedCount,
            'pending_count'     => $pendingCount,
            'rejected_count'    => $rejectedCount,
            'total_reviews'     => $totalReviews,
            'favorites_count'   => $favoritesCount
        ];

        // Recent submissions
        $recentSubmissions = $this->kulinerModel->select('kuliner.*, categories.name as category_name')
                                                 ->join('categories', 'categories.id = kuliner.category_id', 'left')
                                                 ->where('kuliner.user_id', $userId)
                                                 ->orderBy('kuliner.created_at', 'desc')
                                                 ->limit(5)
                                                 ->findAll();
        
        $data['recent_submissions'] = $recentSubmissions;

        // Get dynamic chart data: monthly counts for the past 7 months
        $months = [];
        $kulinerCounts = [];
        $reviewCounts = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $monthStart = date('Y-m-01 00:00:00', strtotime("-$i months"));
            $monthEnd = date('Y-m-t 23:59:59', strtotime("-$i months"));
            $monthLabel = date('M Y', strtotime("-$i months"));
            
            $months[] = $monthLabel;
            
            $kCount = $this->kulinerModel->where('user_id', $userId)
                                         ->where('created_at >=', $monthStart)
                                         ->where('created_at <=', $monthEnd)
                                         ->countAllResults();
            $kulinerCounts[] = $kCount;
            
            $rCount = $this->reviewModel->where('user_id', $userId)
                                       ->where('created_at >=', $monthStart)
                                       ->where('created_at <=', $monthEnd)
                                       ->countAllResults();
            $reviewCounts[] = $rCount;
        }

        $data['chart_data'] = [
            'labels'      => $months,
            'submissions' => $kulinerCounts,
            'reviews'     => $reviewCounts
        ];

        // Approved spots for map
        $data['my_approved_spots'] = $this->kulinerModel->where('user_id', $userId)
                                                        ->where('status', 'approved')
                                                        ->findAll();

        // View contributor dashboard
        return view('contributor/dashboard', $data);
    }

    public function kuliner()
    {
        $userId = session()->get('id');
        
        // List kuliners submitted by this contributor
        $this->kulinerModel->select('kuliner.*, categories.name as category_name')
                           ->join('categories', 'categories.id = kuliner.category_id', 'left')
                           ->where('kuliner.user_id', $userId);

        $kuliners = $this->kulinerModel->paginate(10, 'default');
        
        foreach ($kuliners as &$k) {
            $photo = $this->photoModel->where('kuliner_id', $k['id'])->first();
            $k['foto'] = $photo ? base_url($photo['path']) : base_url('NiceAdmin/assets/img/card.jpg');
        }

        $data['kuliners'] = $kuliners;
        $data['pager']    = $this->kulinerModel->pager;
        return view('contributor/kuliner/index', $data);
    }

    /**
     * 🟢 FUNGSI BARU: Menyembunyikan notifikasi popup berdasarkan ID kuliner menggunakan Session browser
     */
    public function hide_notif($id)
    {
        // Ambil data array session yang sudah ada sekarang
        $viewedNotifs = session()->get('viewed_notifications') ?? [];
        
        // Jika ID kuliner belum ada di dalam daftar yang dibaca, daftarkan
        if (!in_array($id, $viewedNotifs)) {
            $viewedNotifs[] = $id;
            session()->set('viewed_notifications', $viewedNotifs);
        }
        
        // Kembalikan ke halaman daftar kuliner kontributor
        return redirect()->to(site_url('contributor/kuliner'));
    }
}
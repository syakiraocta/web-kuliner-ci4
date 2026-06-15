<?php

namespace App\Controllers;

use App\Models\KulinerModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\ReviewModel;
use App\Models\KulinerPhotoModel;
use App\Models\KulinerTagModel;
use App\Models\FavoriteModel;
use App\Models\ClosureReportModel; // <-- Ditambahkan agar bisa membaca laporan penutupan tempat

class PengunjungController extends BaseController
{
    protected $kulinerModel;
    protected $categoryModel;
    protected $tagModel;
    protected $reviewModel;
    protected $photoModel;
    protected $kulinerTagModel;
    protected $favoriteModel;
    protected $closureModel; // <-- Daftarkan properti model baru

    public function __construct()
    {
        $this->kulinerModel    = new KulinerModel();
        $this->categoryModel   = new CategoryModel();
        $this->tagModel        = new TagModel();
        $this->reviewModel     = new ReviewModel();
        $this->photoModel      = new KulinerPhotoModel();
        $this->kulinerTagModel = new KulinerTagModel();
        $this->favoriteModel   = new FavoriteModel();
        $this->closureModel    = new ClosureReportModel(); // <-- Inisialisasi model baru
        helper(['url', 'form']);
    }

    public function index()
    {
        $data['categories'] = $this->categoryModel->findAll();
        
        // Load approved culinary places
        $kuliners = $this->kulinerModel->getDetailed(null, 'approved');
        
        // For each, get thumbnail photo
        foreach ($kuliners as &$k) {
            $photo = $this->photoModel->where('kuliner_id', $k['id'])->first();
            $k['foto'] = $photo ? base_url($photo['path']) : base_url('NiceAdmin/assets/img/card.jpg');
        }
        
        $data['kuliners'] = $kuliners;
        return view('pengunjung/home', $data);
    }

    public function kuliner()
    {
        $data['categories'] = $this->categoryModel->findAll();
        $data['tags']       = $this->tagModel->findAll();

        // Get filter inputs
        $search = $this->request->getGet('q');
        $category = $this->request->getGet('category');
        $rating = $this->request->getGet('rating');
        $selectedTags = $this->request->getGet('tags') ?? [];
        $radius = $this->request->getGet('radius') ?? 5;

        // Build query for kuliner
        $builder = $this->kulinerModel->select('kuliner.*, categories.name as category_name')
                                      ->join('categories', 'categories.id = kuliner.category_id', 'left')
                                      ->where('kuliner.status', 'approved');

        if (!empty($search)) {
            $builder->groupStart()
                    ->like('kuliner.name', $search)
                    ->orLike('kuliner.address', $search)
                    ->groupEnd();
        }

        if (!empty($category)) {
            $builder->where('kuliner.category_id', $category);
        }

        if (!empty($rating)) {
            $builder->where('kuliner.average_rating >=', $rating);
        }

        // Tag filters (using subquery check or pivot join)
        if (!empty($selectedTags)) {
            $builder->whereIn('kuliner.id', function($subquery) use ($selectedTags) {
                return $subquery->select('kuliner_id')
                                ->from('kuliner_tags')
                                ->whereIn('tag_id', $selectedTags);
            });
        }

        $kuliners = $this->kulinerModel->paginate(6, 'default');
        $data['pager'] = $this->kulinerModel->pager;

        // Load tag names and photos for each item
        foreach ($kuliners as &$k) {
            $photo = $this->photoModel->where('kuliner_id', $k['id'])->first();
            $k['foto'] = $photo ? base_url($photo['path']) : base_url('NiceAdmin/assets/img/card.jpg');

            $tagsAssoc = $this->kulinerTagModel->getTagsByKuliner($k['id']);
            $k['tags'] = array_column($tagsAssoc, 'name');
        }

        $data['kuliners']          = $kuliners;
        $data['search_query']      = $search;
        $data['selected_category'] = $category;
        $data['selected_rating']   = $rating;
        $data['selected_tags']     = $selectedTags;
        $data['radius']            = $radius;

        return view('pengunjung/kuliner/index', $data);
    }

    public function detail($id)
    {
        $kuliner = $this->kulinerModel->getDetailed($id);

        if (!$kuliner || $kuliner['status'] !== 'approved') {
            return redirect()->to(site_url('pengunjung/kuliner'))->with('error', 'Tempat kuliner tidak ditemukan.');
        }

        // Get Photos
        $photosList = $this->photoModel->where('kuliner_id', $id)->findAll();
        $photos = [];
        if (!empty($photosList)) {
            foreach ($photosList as $p) {
                $photos[] = base_url($p['path']);
            }
        } else {
            $photos[] = base_url('NiceAdmin/assets/img/card.jpg');
        }
        $kuliner['photos'] = $photos;

        // Get Tags
        $tagsList = $this->kulinerTagModel->getTagsByKuliner($id);
        $kuliner['tags'] = array_column($tagsList, 'name');

        // Get Reviews
        $reviews = $this->reviewModel->getDetailed(null, null);
        // Filter reviews for this kuliner only
        $reviewsFiltered = array_filter($reviews, function($r) use ($id) {
            return $r['kuliner_id'] == $id;
        });

        // Check if favorite
        $isFavorite = false;
        if (session()->get('isLoggedIn')) {
            $fav = $this->favoriteModel->where('user_id', session()->get('id'))
                                       ->where('kuliner_id', $id)
                                       ->where('first');
            if ($fav) {
                $isFavorite = true;
            }
        }

        // =========================================================================
        // KUNCI UTAMA: Cari laporan penutupan yang kuliner_id cocok DAN statusnya PENDING
        // Jika sudah di-Accept admin, status berubah jadi approved, query ini akan NULL
        // =========================================================================
        $data['closure_report'] = $this->closureModel->where('kuliner_id', $id)
                                                     ->where('status', 'pending')
                                                     ->first();

        $data['kuliner']     = $kuliner;
        $data['reviews']     = array_values($reviewsFiltered);
        $data['is_favorite'] = $isFavorite;

        return view('pengunjung/kuliner/detail', $data);
    }
}
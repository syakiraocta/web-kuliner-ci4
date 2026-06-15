<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\KulinerModel;

class KulinerController extends ResourceController
{
    protected $modelName = 'App\Models\KulinerModel';
    protected $format    = 'json';

    public function index()
    {
        $lat    = $this->request->getGet('lat');
        $lng    = $this->request->getGet('lng');
        $radius = $this->request->getGet('radius') ?? 5; // Default 5 km

        $builder = $this->model->select('kuliner.*, categories.name as category_name')
                              ->join('categories', 'categories.id = kuliner.category_id', 'left')
                              ->where('kuliner.status', 'approved')
                              ->where('kuliner.is_permanently_closed', 0);

        if ($lat !== null && $lng !== null) {
            $lat = (float) $lat;
            $lng = (float) $lng;
            $radius = (float) $radius;

            // Haversine formula in kilometers
            // 6371 is the radius of the Earth in km
            $distanceQuery = "(6371 * acos(cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(latitude))))";
            
            $builder->select("$distanceQuery AS distance");
            $builder->having("distance <=", $radius);
            $builder->orderBy("distance", "asc");
        } else {
            $builder->orderBy("created_at", "desc");
        }

        $kuliners = $builder->findAll();

        // Attach photos
        $photoModel = new \App\Models\KulinerPhotoModel();
        foreach ($kuliners as &$k) {
            $photos = $photoModel->where('kuliner_id', $k['id'])->findAll();
            $k['photos'] = array_map(function($p) {
                return base_url($p['path']);
            }, $photos);
        }

        return $this->respond($kuliners);
    }

    public function show($id = null)
    {
        $kuliner = $this->model->getDetailed($id, 'approved');
        if (!$kuliner || $kuliner['is_permanently_closed'] == 1) {
            return $this->failNotFound('Tempat kuliner tidak ditemukan.');
        }

        // Attach photos & tags
        $photoModel = new \App\Models\KulinerPhotoModel();
        $photos = $photoModel->where('kuliner_id', $id)->findAll();
        $kuliner['photos'] = array_map(function($p) {
            return base_url($p['path']);
        }, $photos);

        $kulinerTagModel = new \App\Models\KulinerTagModel();
        $tags = $kulinerTagModel->getTagsByKuliner($id);
        $kuliner['tags'] = array_column($tags, 'name');

        return $this->respond($kuliner);
    }
}

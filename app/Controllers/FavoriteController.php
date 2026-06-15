<?php

namespace App\Controllers;

use App\Models\FavoriteModel;
use App\Models\KulinerModel;

class FavoriteController extends BaseController
{
    protected $favoriteModel;
    protected $kulinerModel;

    public function __construct()
    {
        $this->favoriteModel = new FavoriteModel();
        $this->kulinerModel  = new KulinerModel();
        helper(['url']);
    }

    public function index()
    {
        $userId = session()->get('id');
        $favorites = $this->favoriteModel->getFavoritesByUser($userId);
        
        $data['favorites'] = $favorites;
        return view('contributor/favorites/index', $data);
    }

    public function toggle($kulinerId)
    {
        $userId = session()->get('id');

        $existing = $this->favoriteModel->where('user_id', $userId)
                                       ->where('kuliner_id', $kulinerId)
                                       ->first();

        if ($existing) {
            $this->favoriteModel->delete($existing['id']);
            $msg = 'Tempat kuliner dihapus dari daftar favorit Anda.';
        } else {
            $this->favoriteModel->insert([
                'user_id'    => $userId,
                'kuliner_id' => $kulinerId
            ]);
            $msg = 'Tempat kuliner ditambahkan ke daftar favorit Anda.';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function remove($id)
    {
        $favorite = $this->favoriteModel->find($id);
        if (!$favorite) {
            return redirect()->to(site_url('contributor/favorites'))->with('error', 'Data favorit tidak ditemukan.');
        }

        // Check ownership
        $userId = session()->get('id');
        if ($favorite['user_id'] != $userId) {
            return redirect()->to(site_url('contributor/favorites'))->with('error', 'Akses ditolak.');
        }

        $this->favoriteModel->delete($id);

        return redirect()->to(site_url('contributor/favorites'))->with('success', 'Dihapus dari favorit.');
    }
}

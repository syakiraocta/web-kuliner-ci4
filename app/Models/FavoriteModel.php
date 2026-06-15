<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table            = 'favorites';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'kuliner_id'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get favorites for a specific user with detailed kuliner info
     */
    public function getFavoritesByUser($userId)
    {
        return $this->select('favorites.*, kuliner.name, kuliner.address, kuliner.average_rating, kuliner.review_count, categories.name as category_name')
                    ->join('kuliner', 'kuliner.id = favorites.kuliner_id')
                    ->join('categories', 'categories.id = kuliner.category_id', 'left')
                    ->where('favorites.user_id', $userId)
                    ->findAll();
    }
}

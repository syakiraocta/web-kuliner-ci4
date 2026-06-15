<?php

namespace App\Models;

use CodeIgniter\Model;

class KulinerModel extends Model
{
    protected $table            = 'kuliner';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'category_id', 'name', 'slug', 'address', 'description', 
        'latitude', 'longitude', 'average_rating', 'review_count', 
        'status', 'is_permanently_closed', 'approved_by', 'approved_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Get kuliner with category name and contributor username
     */
    public function getDetailed($id = null, $status = null)
    {
        $builder = $this->select('kuliner.*, categories.name as category_name, user.username as contributor_name')
                        ->join('categories', 'categories.id = kuliner.category_id', 'left')
                        ->join('user', 'user.id = kuliner.user_id', 'left');

        if ($status !== null) {
            $builder->where('kuliner.status', $status);
        }

        if ($id !== null) {
            return $builder->where('kuliner.id', $id)->first();
        }

        return $builder->findAll();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'reviews';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'kuliner_id', 'rating', 'comment'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Get reviews detailed (with username and kuliner name)
     */
    public function getDetailed($id = null, $userId = null)
    {
        $builder = $this->select('reviews.*, user.username, user.role, kuliner.name as kuliner_name')
                        ->join('user', 'user.id = reviews.user_id', 'left')
                        ->join('kuliner', 'kuliner.id = reviews.kuliner_id', 'left');

        if ($userId !== null) {
            $builder->where('reviews.user_id', $userId);
        }

        if ($id !== null) {
            return $builder->where('reviews.id', $id)->first();
        }

        return $builder->findAll();
    }
}

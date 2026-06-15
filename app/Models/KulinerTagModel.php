<?php

namespace App\Models;

use CodeIgniter\Model;

class KulinerTagModel extends Model
{
    protected $table            = 'kuliner_tags';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kuliner_id', 'tag_id'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get tag names for a specific kuliner ID
     */
    public function getTagsByKuliner($kulinerId)
    {
        return $this->select('tags.id, tags.name, tags.slug')
                    ->join('tags', 'tags.id = kuliner_tags.tag_id')
                    ->where('kuliner_tags.kuliner_id', $kulinerId)
                    ->findAll();
    }
}

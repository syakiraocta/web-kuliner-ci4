<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Warteg',
                'slug'        => 'warteg',
                'description' => 'Makanan prasmanan rumahan khas warung tegal dengan lauk pauk komplit dan terjangkau.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Kafe',
                'slug'        => 'kafe',
                'description' => 'Coffee shop tempat nongkrong santai, nugas, dengan menu kopi, non-kopi, dan camilan modern.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Street Food',
                'slug'        => 'street-food',
                'description' => 'Jajanan pinggir jalan legendaris, seperti batagor, siomay, martabak, dan gorengan hangat.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Minuman',
                'slug'        => 'minuman',
                'description' => 'Aneka minuman segar, boba, jus buah murni, es teh manis jumbo, dan es tradisional.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Dessert',
                'slug'        => 'dessert',
                'description' => 'Kue manis lumer, salad buah segar, es krim, es teler, puding sutra, dan penutup lainnya.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Makanan Berat',
                'slug'        => 'makanan-berat',
                'description' => 'Nasi goreng ruwet, mie ayam ceker, penyetan pedas, bakso sapi urat, soto ayam, porsi kenyang.',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('categories')->insertBatch($data);
    }
}

<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KulinerSeeder extends Seeder
{
    public function run()
    {
        // Query users to map IDs
        $users = $this->db->table('user')->get()->getResultArray();
        $categories = $this->db->table('categories')->get()->getResultArray();
        $tags = $this->db->table('tags')->get()->getResultArray();

        if (empty($users) || empty($categories)) {
            return;
        }

        $userId = $users[0]['id'];
        
        // Map category names to IDs
        $catMap = [];
        foreach ($categories as $cat) {
            $catMap[$cat['name']] = $cat['id'];
        }

        // 22 culinary places around UDINUS Semarang (Imam Bonjol No. 207)
        // Campus coords: -6.9826, 110.4092
        $spots = [
            [
                'name' => 'Penyetan Mas No Nakula',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Nakula I No.5, Semarang',
                'description' => 'Ayam goreng penyet legendaris dengan sambal bawang pedas level maknyus.',
                'latitude' => -6.983000, 'longitude' => 110.408500
            ],
            [
                'name' => 'Warmindo Udinus Pintar',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Imam Bonjol No.205, Semarang',
                'description' => 'Indomie goreng magelangan, intelgoreng, es teh manis jumbo kesukaan mahasiswa.',
                'latitude' => -6.982000, 'longitude' => 110.409800
            ],
            [
                'name' => 'Nasi Goreng Ruwet Imam Bonjol',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Imam Bonjol No.180, Semarang',
                'description' => 'Nasi goreng campur mie dengan aroma khas wajan tanah liat tradisional.',
                'latitude' => -6.981500, 'longitude' => 110.407500
            ],
            [
                'name' => 'Es Teler Sadewa Segar',
                'category' => 'Pencuci Mulut (Dessert)',
                'address' => 'Jl. Sadewa Raya No.12, Semarang',
                'description' => 'Es teler dengan isian nangka manis, alpukat mentega, kelapa muda dan susu kental manis.',
                'latitude' => -6.984000, 'longitude' => 110.406000
            ],
            [
                'name' => 'Ayam Geprek Pemuda Pedas',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Pemuda No.138, Semarang',
                'description' => 'Ayam geprek krispi dengan pilihan sambal korek pedas level 1 sampai 10.',
                'latitude' => -6.980500, 'longitude' => 110.411000
            ],
            [
                'name' => 'Tahu Gimbal Pak Edi Sadewa',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Sadewa II No.18, Semarang',
                'description' => 'Tahu gimbal khas Semarang dengan bumbu kacang petis udang kental dan renyahnya gimbal udang.',
                'latitude' => -6.985500, 'longitude' => 110.410500
            ],
            [
                'name' => 'Kopi Susu Nakula',
                'category' => 'Minuman & Kopi',
                'address' => 'Jl. Nakula Raya No.22, Semarang',
                'description' => 'Kopi susu gula aren dengan cita rasa creamy dan espresso yang mantap.',
                'latitude' => -6.983500, 'longitude' => 110.407000
            ],
            [
                'name' => 'Batagor Sadewa',
                'category' => 'Jajanan & Cemilan',
                'address' => 'Jl. Sadewa IV No.4, Semarang',
                'description' => 'Batagor renyah dengan bumbu kacang gurih manis khas Bandung.',
                'latitude' => -6.984500, 'longitude' => 110.405500
            ],
            [
                'name' => 'Mie Ayam Ceker Pemuda',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Pemuda No.150, Semarang',
                'description' => 'Mie ayam pangsit ceker kecap manis gurih dengan porsi yang sangat melimpah.',
                'latitude' => -6.979500, 'longitude' => 110.412500
            ],
            [
                'name' => 'Roti Bakar Udinus',
                'category' => 'Jajanan & Cemilan',
                'address' => 'Jl. Imam Bonjol No.207 (Kantin Kampus), Semarang',
                'description' => 'Roti bakar cokelat keju susu lumer dengan mentega premium.',
                'latitude' => -6.982200, 'longitude' => 110.409900
            ],
            [
                'name' => 'Jus Buah Segar Imam Bonjol',
                'category' => 'Minuman & Kopi',
                'address' => 'Jl. Imam Bonjol No.195, Semarang',
                'description' => 'Aneka jus buah segar alami tanpa pemanis buatan, porsi gelas besar.',
                'latitude' => -6.981800, 'longitude' => 110.408000
            ],
            [
                'name' => 'Bakso Sapi Sadewa',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Sadewa Raya No.45, Semarang',
                'description' => 'Bakso urat sapi asli dengan kuah kaldu bening gurih segar.',
                'latitude' => -6.983800, 'longitude' => 110.406200
            ],
            [
                'name' => 'Pisang Keju Pemuda',
                'category' => 'Jajanan & Cemilan',
                'address' => 'Jl. Pemuda No.142, Semarang',
                'description' => 'Pisang goreng keju cokelat susu melimpah dengan tekstur renyah dan empuk.',
                'latitude' => -6.980200, 'longitude' => 110.411500
            ],
            [
                'name' => 'Soto Ayam Kampus Udinus',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Nakula I No.2, Semarang',
                'description' => 'Soto ayam khas Semarang kuah bening segar dengan taburan bawang putih goreng.',
                'latitude' => -6.982800, 'longitude' => 110.409000
            ],
            [
                'name' => 'Siomay Bandung Nakula',
                'category' => 'Jajanan & Cemilan',
                'address' => 'Jl. Nakula I No.12, Semarang',
                'description' => 'Siomay ikan tenggiri asli kenyal dipadukan bumbu kacang pedas sedang.',
                'latitude' => -6.983200, 'longitude' => 110.408200
            ],
            [
                'name' => 'Es Kelapa Muda Sadewa',
                'category' => 'Minuman & Kopi',
                'address' => 'Jl. Sadewa Raya No.3, Semarang',
                'description' => 'Es kelapa muda murni segar dengan gula merah cair asli.',
                'latitude' => -6.984200, 'longitude' => 110.405800
            ],
            [
                'name' => 'Gado-Gado Ibu Sri',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Imam Bonjol No.201, Semarang',
                'description' => 'Gado-gado sayuran segar siraman bumbu kacang kental pedas manis.',
                'latitude' => -6.981000, 'longitude' => 110.409500
            ],
            [
                'name' => 'Cilok Kuah Pedas Udinus',
                'category' => 'Jajanan & Cemilan',
                'address' => 'Jl. Imam Bonjol No.207, Semarang',
                'description' => 'Cilok kenyal kuah kaldu mercon pedas gurih taburan daun bawang.',
                'latitude' => -6.982400, 'longitude' => 110.409300
            ],
            [
                'name' => 'Kopi Kenangan Pemuda',
                'category' => 'Minuman & Kopi',
                'address' => 'Jl. Pemuda No.120, Semarang',
                'description' => 'Kopi susu hits kekinian Kopi Kenangan Mantan dengan gula aren murni.',
                'latitude' => -6.979800, 'longitude' => 110.412000
            ],
            [
                'name' => 'Pempek Cinde Semarang',
                'category' => 'Makanan Berat',
                'address' => 'Jl. Cinde Raya No.8, Semarang',
                'description' => 'Pempek Palembang asli dengan kuah cuko pedas asam manis pas.',
                'latitude' => -6.985000, 'longitude' => 110.408800
            ],
            [
                'name' => 'Kue Pancong Lumer Sadewa',
                'category' => 'Pencuci Mulut (Dessert)',
                'address' => 'Jl. Sadewa Raya No.24, Semarang',
                'description' => 'Kue pancong lumer rasa matcha oreo dan keju susu cokelat manis gurih.',
                'latitude' => -6.984400, 'longitude' => 110.406400
            ],
            [
                'name' => 'Angkringan Pak Kumis Nakula',
                'category' => 'Jajanan & Cemilan',
                'address' => 'Jl. Nakula Raya No.10, Semarang',
                'description' => 'Nasi kucing teri, sambal teri, aneka sate telur puyuh, sate usus bakar merakyat.',
                'latitude' => -6.983600, 'longitude' => 110.407800
            ]
        ];

        // Insert culinary spots
        foreach ($spots as $spot) {
            $catId = $catMap[$spot['category']] ?? $categories[0]['id'];
            $slug = url_title($spot['name'], '-', true) . '-' . time() . rand(10,99);

            $data = [
                'user_id'               => $userId,
                'category_id'           => $catId,
                'name'                  => $spot['name'],
                'slug'                  => $slug,
                'address'               => $spot['address'],
                'description'           => $spot['description'],
                'latitude'              => $spot['latitude'],
                'longitude'             => $spot['longitude'],
                'average_rating'        => 0.0,
                'review_count'          => 0,
                'status'                => 'approved',
                'is_permanently_closed' => 0,
                'approved_by'           => $userId,
                'approved_at'           => date('Y-m-d H:i:s'),
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ];

            $this->db->table('kuliner')->insert($data);
            $kulinerId = $this->db->insertID();

            // Link image
            $this->db->table('kuliner_photos')->insert([
                'kuliner_id' => $kulinerId,
                'path'       => 'NiceAdmin/assets/img/card.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Add 1-2 random tags
            if (!empty($tags)) {
                $randTag1 = $tags[rand(0, count($tags) - 1)]['id'];
                $this->db->table('kuliner_tags')->insert([
                    'kuliner_id' => $kulinerId,
                    'tag_id'     => $randTag1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                if (rand(0, 1) === 1) {
                    $randTag2 = $tags[rand(0, count($tags) - 1)]['id'];
                    if ($randTag2 != $randTag1) {
                        $this->db->table('kuliner_tags')->insert([
                            'kuliner_id' => $kulinerId,
                            'tag_id'     => $randTag2,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }
        }
    }
}

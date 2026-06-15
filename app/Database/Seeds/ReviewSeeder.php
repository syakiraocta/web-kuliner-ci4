<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $users = $this->db->table('user')->get()->getResultArray();
        $kuliners = $this->db->table('kuliner')->get()->getResultArray();

        if (empty($users) || empty($kuliners)) {
            return;
        }

        $comments = [
            'Rasa makanan sangat enak dan porsi melimpah ruah!',
            'Tempatnya bersih, pelayanan ramah dan cepat, mantap.',
            'Harga bersahabat sekali untuk dompet mahasiswa Udinus.',
            'Sangat direkomendasikan bagi pecinta kuliner legendaris Semarang.',
            'Sambalnya pedas mantap luar biasa, bikin keringatan!',
            'Kualitas rasa bintang lima, harga kaki lima.',
            'Tempat nongkrong asyik, instagrammable, kopi susunya mantap.',
            'Porsi besar kenyang banget, rasa kuahnya gurih mantap.',
            'Selalu ramai pas jam makan siang, harus sabar antre.',
            'Daun bawang segar, daging empuk, bumbu kacangnya meresap.'
        ];

        $reviewBatch = [];

        foreach ($kuliners as $k) {
            // Add 1 to 3 reviews per kuliner
            $numReviews = rand(1, 3);
            $selectedUsers = [];

            for ($i = 0; $i < $numReviews; $i++) {
                $user = $users[rand(0, count($users) - 1)];
                
                // Prevent duplicate review by same user on same kuliner
                if (in_array($user['id'], $selectedUsers)) {
                    continue;
                }
                $selectedUsers[] = $user['id'];

                $reviewBatch[] = [
                    'user_id'    => $user['id'],
                    'kuliner_id' => $k['id'],
                    'rating'     => rand(3, 5),
                    'comment'    => $comments[rand(0, count($comments) - 1)],
                    'created_at' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 10) . ' days')),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        if (!empty($reviewBatch)) {
            $this->db->table('reviews')->insertBatch($reviewBatch);
        }

        // Recalculate average rating & review count for each kuliner
        $updatedKuliners = $this->db->table('kuliner')->get()->getResultArray();
        foreach ($updatedKuliners as $uk) {
            $allReviews = $this->db->table('reviews')->where('kuliner_id', $uk['id'])->get()->getResultArray();
            $totalRating = 0;
            $count = count($allReviews);

            if ($count > 0) {
                foreach ($allReviews as $r) {
                    $totalRating += $r['rating'];
                }
                $avgRating = $totalRating / $count;
            } else {
                $avgRating = 0.0;
            }

            $this->db->table('kuliner')->where('id', $uk['id'])->update([
                'average_rating' => $avgRating,
                'review_count'   => $count
            ]);
        }
    }
}

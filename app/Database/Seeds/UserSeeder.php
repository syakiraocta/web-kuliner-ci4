<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $faker = \Faker\Factory::create('id_ID');

        // 1. Seed default admin account
        $adminData = [
            'username'   => 'admin',
            'email'      => 'admin@example.com',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => date("Y-m-d H:i:s"),
            'updated_at' => date("Y-m-d H:i:s")
        ];
        $this->db->table('user')->insert($adminData);

        // 2. Seed 10 contributors only
        for ($i = 0; $i < 10; $i++) {
            $username = $faker->unique()->userName;
            // Ensure username is at least 5 chars (to pass min_length[5] validation if needed, though faker usually is)
            while (strlen($username) < 5) {
                $username = $faker->unique()->userName;
            }

            $data = [
                'username'   => $username,
                'email'      => $faker->unique()->email,
                'password'   => password_hash('123456', PASSWORD_DEFAULT),
                'role'       => 'kontributor',
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s")
            ];
            $this->db->table('user')->insert($data);
        }
    }
}
<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks to truncate all tables
        $this->db->disableForeignKeyChecks();

        // Truncate all tables in relation order
        $this->db->table('reviews')->truncate();
        $this->db->table('favorites')->truncate();
        $this->db->table('closure_reports')->truncate();
        $this->db->table('kuliner_tags')->truncate();
        $this->db->table('kuliner_photos')->truncate();
        $this->db->table('kuliner')->truncate();
        $this->db->table('tags')->truncate();
        $this->db->table('categories')->truncate();
        $this->db->table('user')->truncate();

        // Re-enable foreign key checks
        $this->db->enableForeignKeyChecks();

        // 1. Run UserSeeder
        $this->call('UserSeeder');

        // 2. Run CategorySeeder
        $this->call('CategorySeeder');

        // 3. Run TagSeeder
        $this->call('TagSeeder');

        // 4. Run KulinerSeeder
        $this->call('KulinerSeeder');

        // 5. Run ReviewSeeder
        $this->call('ReviewSeeder');
    }
}

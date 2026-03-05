<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Surveys extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'name' => 'Emprendimiento', 'created_at' => '2026-01-01 12:00:00', 'updated_at' => '2026-01-01 12:00:00'],
            ['id' => 2, 'name' => 'Empresa', 'created_at' => '2026-01-01 12:00:00', 'updated_at' => '2026-01-01 12:00:00'],
        ];

        $this->db->table('surveys')->insertBatch($data);
    }
}

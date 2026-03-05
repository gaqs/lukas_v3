<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ResultCategory extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'status' => 'Guardado', 'created_at' => '2026-01-01 12:00:00', 'updated_at' => '2026-01-01 12:00:00'],
            ['id' => 2, 'status' => 'Enviado', 'created_at' => '2026-01-01 12:00:00', 'updated_at' => '2026-01-01 12:00:00'],
            ['id' => 3, 'status' => 'Eliminado', 'created_at' => '2026-01-01 12:00:00', 'updated_at' => '2026-01-01 12:00:00'],
        ];

        $this->db->table('results_category')->insertBatch($data);
    }
}

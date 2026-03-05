<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NativeGroup extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'name' => 'Picunches', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 2, 'name' => 'Mapuches', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 3, 'name' => 'Huilliches', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 4, 'name' => 'Rapanui', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 5, 'name' => 'Diaguitas', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 6, 'name' => 'Atacameños', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 7, 'name' => 'Caucahués', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 8, 'name' => 'Changos', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 9, 'name' => 'Cuncos', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 10, 'name' => 'Kawesqar', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 11, 'name' => 'Yaganes', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 12, 'name' => 'Aonikenk', 'created_at' => '2025-01-01 12:00:00'],
            ['id' => 13, 'name' => 'Selknam', 'created_at' => '2025-01-01 12:00:00'],
        ];

        $this->db->table('native_group')->insertBatch($data);
    }
}

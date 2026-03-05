<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNativeGroupTable extends Migration
{
    public function up()
    {
        // Tabla native_group
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('native_group');
    }

    public function down()
    {
        $this->forge->dropTable('native_group');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddResultCategoryTable extends Migration
{
    public function up()
    {
         // Tabla results_category
         $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('results_category');
    }

    public function down()
    {
        $this->forge->dropTable('results_category');
    }
}

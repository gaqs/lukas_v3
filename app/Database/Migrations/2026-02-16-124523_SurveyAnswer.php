<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SurveyAnswers extends Migration
{
    public function up()
    {
        // Tabla survey_answers
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'users_surveys_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'section' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'question_number' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'answer' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'score' => [
                'type'       => 'INT',
                'constraint' => 11,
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
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true); // Clave primaria
        $this->forge->addKey('users_surveys_id'); // Índice en users_surveys_id

        $this->forge->createTable('survey_answers');
    }

    public function down()
    {
        $this->forge->dropTable('survey_answers');
    }
}

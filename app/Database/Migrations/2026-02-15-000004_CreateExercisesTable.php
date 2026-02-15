<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExercisesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'level_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'question_text' => [
                'type' => 'TEXT',
            ],
            'question_type' => [
                'type'       => 'ENUM',
                'constraint' => ['multiple_choice', 'input', 'drag_drop'],
                'default'    => 'multiple_choice',
            ],
            'correct_answer' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'option_a' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'option_b' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'option_c' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'option_d' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'drag_data' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'points' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 1,
            ],
            'time_limit' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('level_id', 'levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('exercises');
    }

    public function down()
    {
        $this->forge->dropTable('exercises');
    }
}

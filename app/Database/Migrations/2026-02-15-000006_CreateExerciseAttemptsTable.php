<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateExerciseAttemptsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'session_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'exercise_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'child_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'answer_given' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'is_correct' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'time_spent' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'stars_earned' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'attempted_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('session_id', 'game_sessions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('exercise_id', 'exercises', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('child_id', 'children', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('exercise_attempts');
    }

    public function down()
    {
        $this->forge->dropTable('exercise_attempts');
    }
}

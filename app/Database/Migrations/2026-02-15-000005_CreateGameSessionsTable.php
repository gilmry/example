<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGameSessionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'child_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'level_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'started_at' => [
                'type' => 'DATETIME',
            ],
            'completed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'total_score' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'total_questions' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'correct_answers' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'duration_seconds' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('child_id', 'children', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('level_id', 'levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('game_sessions');
    }

    public function down()
    {
        $this->forge->dropTable('game_sessions');
    }
}

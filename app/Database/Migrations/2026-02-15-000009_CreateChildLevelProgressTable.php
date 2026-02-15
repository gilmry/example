<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateChildLevelProgressTable extends Migration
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
            'best_score' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'attempts_count' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'is_unlocked' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'is_completed' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'first_completed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['child_id', 'level_id']);
        $this->forge->addForeignKey('child_id', 'children', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('level_id', 'levels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('child_level_progress');
    }

    public function down()
    {
        $this->forge->dropTable('child_level_progress');
    }
}

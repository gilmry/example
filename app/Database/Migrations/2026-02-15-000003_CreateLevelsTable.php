<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLevelsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'difficulty' => [
                'type'       => 'TINYINT',
                'unsigned'   => true,
            ],
            'level_order' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
            ],
            'is_enabled' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'min_age' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
                'default'  => 4,
            ],
            'passing_score' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 3,
            ],
            'badge_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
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
        $this->forge->addUniqueKey('level_order');
        $this->forge->createTable('levels');
    }

    public function down()
    {
        $this->forge->dropTable('levels');
    }
}

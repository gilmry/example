<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBadgesTable extends Migration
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
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'criteria_type' => [
                'type'       => 'ENUM',
                'constraint' => ['level_complete', 'stars_count', 'perfect_score', 'streak'],
            ],
            'criteria_value' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('badges');
    }

    public function down()
    {
        $this->forge->dropTable('badges');
    }
}

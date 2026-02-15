<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateChildBadgesTable extends Migration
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
            'badge_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'earned_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['child_id', 'badge_id']);
        $this->forge->addForeignKey('child_id', 'children', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('badge_id', 'badges', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('child_badges');
    }

    public function down()
    {
        $this->forge->dropTable('child_badges');
    }
}

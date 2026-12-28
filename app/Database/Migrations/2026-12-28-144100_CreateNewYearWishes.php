<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNewYearWishes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'message' => ['type' => 'TEXT'],
            'picture' => ['type' => 'MEDIUMTEXT', 'null' => true],
            'approved' => ['type' => 'TINYINT', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['approved', 'id']);
        $this->forge->createTable('ny2570_wishes');
    }

    public function down()
    {
        $this->forge->dropTable('ny2570_wishes');
    }
}

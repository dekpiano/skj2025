<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewsPresentation extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_news', [
            'news_pinned' => ['type' => 'TINYINT', 'default' => 0],
            'news_short_title' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'news_summary' => ['type' => 'TEXT', 'null' => true],
            'news_documents' => ['type' => 'TEXT', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_news', ['news_pinned', 'news_short_title', 'news_summary', 'news_documents']);
    }
}

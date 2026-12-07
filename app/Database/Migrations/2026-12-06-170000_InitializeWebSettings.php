<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitializeWebSettings extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('tb_web_settings')) {
            $this->forge->addField([
                'setting_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'setting_name' => ['type' => 'VARCHAR', 'constraint' => 100],
                'setting_value' => ['type' => 'TEXT', 'null' => true],
                'setting_description' => ['type' => 'TEXT', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('setting_id', true);
            $this->forge->createTable('tb_web_settings');
        } else {
            $this->forge->modifyColumn('tb_web_settings', [
                'setting_value' => ['type' => 'TEXT', 'null' => true],
            ]);
        }

        $table = $this->db->table('tb_web_settings');
        $legacy = $table->where('setting_name', 'welcome_modal_image')->get()->getRowArray();
        $defaults = [
            'festival_theme' => ['on', 'เปิด-ปิดธีมเทศกาล'],
            'welcome_modal_status' => ['off', 'เปิด-ปิดป๊อปอัปหน้าแรก'],
            'welcome_modal_images' => [
                $legacy ? json_encode([$legacy['setting_value']], JSON_UNESCAPED_UNICODE) : json_encode(['24 ตุลาคม ไว้อาลัยพระพันปีหลวง.png'], JSON_UNESCAPED_UNICODE),
                'รายชื่อรูปภาพป๊อปอัปหน้าแรกในรูปแบบ JSON',
            ],
        ];
        foreach ($defaults as $name => [$value, $description]) {
            if (! $this->db->table('tb_web_settings')->where('setting_name', $name)->countAllResults()) {
                $this->db->table('tb_web_settings')->insert([
                    'setting_name' => $name,
                    'setting_value' => $value,
                    'setting_description' => $description,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function down()
    {
        // Keep settings and user data when rolling back.
    }
}

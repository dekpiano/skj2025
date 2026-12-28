<?php

namespace App\Models;

use CodeIgniter\Model;

class WebSettingsModel extends Model
{
    protected $table = 'tb_web_settings';
    protected $primaryKey = 'setting_id';
    protected $allowedFields = ['setting_name', 'setting_value', 'setting_description', 'updated_at'];

    /**
     * Get setting by name
     */
    public function getStatus($name)
    {
        $setting = $this->where('setting_name', $name)->first();
        return $setting ? $setting['setting_value'] : 'off';
    }

    public static function newYear2570Active(string $festivalStatus): bool
    {
        $today = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Bangkok')))->format('Y-m-d');
        return $festivalStatus === 'on' && $today >= '2026-12-28' && $today <= '2027-01-10';
    }

    public function getFestivalStatus()
    {
        if ($this->getStatus('festival_theme') !== 'on') {
            return 'off';
        }

        $schedule = json_decode($this->getStatus('festival_schedule') ?: '', true);
        if (! is_array($schedule) || empty($schedule['enabled'])) {
            return 'on';
        }

        if (empty($schedule['start']) || empty($schedule['end'])) {
            return 'off';
        }

        try {
            $timezone = new \DateTimeZone('Asia/Bangkok');
            $now = new \DateTimeImmutable('now', $timezone);
            $start = new \DateTimeImmutable($schedule['start'], $timezone);
            $end = new \DateTimeImmutable($schedule['end'], $timezone);
            return $now >= $start && $now < $end ? 'on' : 'off';
        } catch (\Throwable $e) {
            return 'off';
        }
    }

    /**
     * Update setting by name
     */
    public function updateStatus($name, $value)
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
        $exists = $builder->where('setting_name', $name)->countAllResults();
        
        if ($exists > 0) {
            return $builder->where('setting_name', $name)->update([
                'setting_value' => $value,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            return $builder->insert([
                'setting_name' => $name,
                'setting_value' => $value,
                'setting_description' => 'Auto-created setting',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}

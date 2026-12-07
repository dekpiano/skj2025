<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WebSettingsModel;

class ConAdminSettings extends BaseController
{
    public function index()
    {
        $settingsModel = new WebSettingsModel();
        
        $data = [
            'title' => "ตั้งค่าระบบ",
            'description' => "จัดการการตั้งค่าต่างๆ ของเว็บไซต์",
            'settings' => $settingsModel->whereNotIn('setting_name', ['welcome_modal_status', 'welcome_modal_image', 'festival_schedule'])->findAll(),
            'festivalSchedule' => json_decode($settingsModel->getStatus('festival_schedule') ?: '', true) ?: [],
            'festivalActive' => $settingsModel->getFestivalStatus() === 'on',
        ];

        return view('Admin/PageAdminSettings/AdminSettingsMain', array_merge($this->data, $data));
    }

    public function saveFestivalSchedule()
    {
        $enabled = $this->request->getPost('enabled') === '1';
        $start = (string) $this->request->getPost('start');
        $end = (string) $this->request->getPost('end');
        if ($enabled) {
            $timezone = new \DateTimeZone('Asia/Bangkok');
            $startDate = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $start, $timezone);
            $endDate = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $end, $timezone);
            if (! $startDate || ! $endDate || $startDate->format('Y-m-d\TH:i') !== $start || $endDate->format('Y-m-d\TH:i') !== $end || $endDate <= $startDate) {
                return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'กรุณาระบุวันเวลาเริ่มและสิ้นสุดให้ถูกต้อง โดยเวลาสิ้นสุดต้องอยู่หลังเวลาเริ่ม']);
            }
        }
        $value = json_encode(['enabled' => $enabled, 'start' => $start, 'end' => $end], JSON_UNESCAPED_UNICODE);
        $saved = (new WebSettingsModel())->updateStatus('festival_schedule', $value);
        return $this->response->setStatusCode($saved ? 200 : 500)->setJSON(['status' => $saved ? 'success' : 'error', 'message' => $saved ? 'บันทึกเวลาธีมเทศกาลแล้ว' : 'ไม่สามารถบันทึกได้']);
    }

    public function toggleFestival()
    {
        $status = $this->request->getPost('status');
        $model = new WebSettingsModel();
        
        if ($model->updateStatus('festival_theme', $status)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'ปรับปรุงสถานะธีมเทศกาลเรียบร้อยแล้ว']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ไม่สามารถปรับปรุงสถานะได้']);
        }
    }

    public function updateSetting()
    {
        $id = $this->request->getPost('id');
        $value = $this->request->getPost('value');
        
        $model = new WebSettingsModel();
        if ($model->update($id, ['setting_value' => $value, 'updated_at' => date('Y-m-d H:i:s')])) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'บันทึกข้อมูลเรียบร้อยแล้ว']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ไม่สามารถบันทึกข้อมูลได้']);
        }
    }
}

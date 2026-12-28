<?php

namespace App\Controllers\User;

use App\Models\WebSettingsModel;
use App\Services\NewYearPictures;
use CodeIgniter\Controller;

class NewYearWishes extends Controller
{
    private function enabled(): bool
    {
        return WebSettingsModel::newYear2570Active((new WebSettingsModel())->getFestivalStatus());
    }

    public function feed()
    {
        if (!$this->enabled()) {
            return $this->error('ปิดรับคำอวยพรแล้ว');
        }
        $query = db_connect()->table('ny2570_wishes')->where('approved', 1);
        $search = trim((string) $this->request->getGet('q'));
        $search = mb_substr(preg_replace('/[\p{Cc}\p{Cf}]/u', '', $search), 0, 100);
        if ($search !== '') {
            $query->like('message', $search, 'both', null, true);
        }
        $page = max(1, min(1000000, (int) $this->request->getGet('page')));
        $rows = $query->orderBy('id', 'DESC')->get(7, ($page - 1) * 6)->getResultArray();
        return $this->response->noCache()->setJSON([
            'items' => array_map([new NewYearPictures(), 'display'], array_slice($rows, 0, 6)),
            'more' => $page > 1,
            'next' => count($rows) > 6 ? $page + 1 : null,
            'token' => csrf_token(), 'hash' => csrf_hash(),
        ]);
    }

    private function error(string $message)
    {
        return $this->response->setStatusCode(422)->setJSON(['error' => $message]);
    }

    public function submit()
    {
        if (!$this->enabled()) {
            return $this->error('ปิดรับคำอวยพรแล้ว');
        }
        $key = 'ny2570-' . md5($this->request->getIPAddress());
        if (!service('throttler')->check($key, 10, 60)) {
            return $this->error('ส่งบ่อยเกินไป โปรดลองใหม่ในอีกสักครู่');
        }
        $text = $this->request->getPost('message') ?? '';
        if (!is_string($text) || !mb_check_encoding($text, 'UTF-8') || mb_strlen($text) > 300) {
            return $this->error('กรุณาใช้ข้อความไม่เกิน 300 ตัวอักษร');
        }
        $text = trim(preg_replace('/[\p{Cf}\x00-\x09\x0B-\x1F]/u', '', $text));
        $plain = preg_replace('/[^\p{L}\p{M}]+/u', '', \Normalizer::normalize($text, \Normalizer::FORM_KC));
        $plain = str_replace("ํา", "ำ", $plain);
        $plain = preg_replace('/[่้๊๋์]/u', '', $plain);
        if (preg_match('/เหีย(?!ว)|ไอสัตว|อีสัตว|สัส|ควย|เย็ด|หี(?!บ)|อีดอก|อีเวร|ไอเวร|ไอควาย|อีควาย|ชิบหาย|ฉิบหาย|ชาติชัว|สันดาน|ระยำ|มึง|กู(?!ล)|fuck|shit|bitch|asshole/iu', $plain)) {
            return $this->error('พบคำไม่สุภาพ กรุณาแก้ไขคำอวยพร');
        }
        $pictures = new NewYearPictures();
        $picture = null;
        $file = $this->request->getFile('picture');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize() > 5 * 1024 * 1024) {
                return $this->error('กรุณาเลือกรูปไม่เกิน 5 MB');
            }
            $path = $file->getTempName();
            $info = @getimagesize($path);
            if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)
                || $info[0] * $info[1] > 16000000 || max($info[0], $info[1]) > 6000) {
                return $this->error('รองรับ JPG หรือ PNG ไม่เกิน 16 ล้านพิกเซล ด้านละไม่เกิน 6000 px');
            }
            $source = @imagecreatefromstring(file_get_contents($path));
            if (!$source) {
                return $this->error('ไม่สามารถอ่านรูปภาพได้');
            }
            try {
                $picture = $pictures->store($source);
            } catch (\Throwable $e) {
                log_message('error', 'New Year upload: {error}', ['error' => $e->getMessage()]);
                return $this->response->setStatusCode(503)->setJSON(['error' => 'อัปโหลดรูปไม่สำเร็จ กรุณาลองใหม่']);
            }
        }
        if (!$picture && !preg_match('/[\p{L}\p{N}\p{So}]/u', $text)) {
            return $this->error('กรุณาเขียนคำอวยพรหรือเลือกรูปภาพ');
        }
        $item = ['message' => $text, 'picture' => $picture];
        try {
            $saved = db_connect()->table('ny2570_wishes')->insert($item + ['approved' => 1]);
        } catch (\Throwable $e) {
            $saved = false;
            log_message('error', 'New Year wish insert failed');
        }
        if (!$saved) {
            $pictures->remove($picture);
            return $this->response->setStatusCode(500)->setJSON(['error' => 'บันทึกไม่สำเร็จ']);
        }
        return $this->response->setJSON([
            'published' => true,
            'item' => $pictures->display($item),
        ]);
    }
}

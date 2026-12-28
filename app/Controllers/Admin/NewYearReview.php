<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\NewYearPictures;

class NewYearReview extends BaseController
{
    private function syncLocalWish(int $id, array $row): void
    {
        $pictures = new NewYearPictures();
        $remote = null;
        try {
            $remote = $pictures->syncLocal($row['picture'] ?? '');
            $db = db_connect();
            $updated = $db->table('ny2570_wishes')->where('id', $id)
                ->where('picture', $row['picture'])->update(['picture' => $remote]);
            if (!$updated || $db->affectedRows() !== 1) {
                throw new \RuntimeException('รูปถูกแก้ไขระหว่างซิงค์');
            }
        } catch (\Throwable $e) {
            if ($remote !== null) {
                $pictures->remove($remote);
            }
            throw $e;
        }
        if (!$pictures->remove($row['picture'])) {
            throw new \RuntimeException('ย้ายแล้ว แต่ลบไฟล์สำรองบน Server หลักไม่ครบ');
        }
    }

    public function index()
    {
        $page = max(1, (int) $this->request->getGet('page'));
        $rows = db_connect()->table('ny2570_wishes')->orderBy('approved')->orderBy('id', 'DESC')
            ->get(9, ($page - 1) * 8)->getResultArray();
        $localCount = db_connect()->table('ny2570_wishes')->like('picture', '"local":true')->countAllResults();
        return view('Admin/NewYearReview', array_merge($this->data, [
            'title' => 'ตรวจคำอวยพรปีใหม่ 2570', 'description' => 'จัดการข้อความและภาพบนกระดานคำอวยพร',
            'rows' => array_map([new NewYearPictures(), 'display'], $rows), 'page' => $page,
            'localCount' => $localCount,
        ]));
    }

    public function moderate($id)
    {
        $query = db_connect()->table('ny2570_wishes')->where('id', (int) $id);
        $action = $this->request->getPost('action');
        if ($action === 'sync') {
            $row = $query->get()->getRowArray();
            try {
                if (!$row) {
                    throw new \RuntimeException('ไม่พบรายการคำอวยพร');
                }
                $this->syncLocalWish((int) $id, $row);
            } catch (\Throwable $e) {
                log_message('error', 'New Year sync failed: {reason}', ['reason' => $e->getMessage()]);
                return redirect()->back()->with('pictureError', 'ย้ายรูปไม่สำเร็จ: ' . $e->getMessage());
            }
            return redirect()->back()->with('pictureSuccess', 'ย้ายและตรวจสอบภาพทั้งสองขนาดแล้ว');
        } elseif ($action === 'approve') {
            $query->update(['approved' => 1]);
        } elseif ($action === 'delete') {
            $row = $query->get()->getRowArray();
            if ($row && $query->where('id', (int) $id)->delete()) {
                if (!(new NewYearPictures())->remove($row['picture'])) {
                    return redirect()->to(base_url('Admin/NewYear2570'))
                        ->with('pictureError', 'ลบคำอวยพรแล้ว แต่ลบรูปไม่ครบ โปรดตรวจสอบบันทึกระบบ');
                }
            }
        }
        return redirect()->to(base_url('Admin/NewYear2570'));
    }

    public function syncAll()
    {
        $rows = db_connect()->table('ny2570_wishes')
            ->like('picture', '"local":true')
            ->orderBy('id')->get()->getResultArray();
        $success = 0;
        $failed = [];
        foreach ($rows as $row) {
            try {
                $this->syncLocalWish((int) $row['id'], $row);
                $success++;
            } catch (\Throwable $e) {
                log_message('error', 'New Year bulk sync failed for wish {id}: {reason}', [
                    'id' => $row['id'], 'reason' => $e->getMessage(),
                ]);
                $failed[] = '#' . $row['id'] . ': ' . $e->getMessage();
            }
        }
        $message = "ซิงค์สำเร็จ {$success} รายการ";
        if ($failed) {
            $message .= ' · ไม่สำเร็จ ' . count($failed) . ' รายการ: ' . implode(' | ', array_slice($failed, 0, 5));
            if (count($failed) > 5) {
                $message .= ' | และอีก ' . (count($failed) - 5) . ' รายการ';
            }
            return redirect()->to(base_url('Admin/NewYear2570'))->with('pictureError', $message);
        }
        return redirect()->to(base_url('Admin/NewYear2570'))->with('pictureSuccess', $message);
    }
}

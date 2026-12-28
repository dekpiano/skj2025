<?= $this->extend('Admin/layout/AdminLayout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h3>ตรวจคำอวยพรปีใหม่ 2570</h3>
    <?php if ($success = session()->getFlashdata('pictureSuccess')): ?>
        <div class="alert alert-success"><?= esc($success) ?></div>
    <?php endif ?>
    <?php if ($error = session()->getFlashdata('pictureError')): ?>
        <div class="alert alert-warning"><?= esc($error) ?></div>
    <?php endif ?>
    <?php if ($localCount > 0): ?>
        <form method="post" action="<?= base_url('Admin/NewYear2570/SyncAll') ?>" class="card card-body border-info mb-3">
            <?= csrf_field() ?>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span>มีภาพสำรองรอย้ายไปเซิร์ฟเวอร์รูปภาพ <strong><?= number_format($localCount) ?></strong> รายการ</span>
                <button class="btn btn-info" type="submit" onclick="return confirm('ซิงค์ภาพสำรองทั้งหมดไปยัง skj.nsnpao.go.th หรือไม่?')">
                    <i class="bx bx-cloud-upload me-1"></i> ซิงค์ภาพสำรองทั้งหมด
                </button>
            </div>
        </form>
    <?php endif ?>
    <p>คำอวยพรใหม่ที่ผ่านเงื่อนไขจะเผยแพร่ทันที ผู้ดูแลสามารถลบข้อความหรือภาพที่ไม่เหมาะสมได้</p>
    <?php if (!$rows): ?>ไม่มีรายการในหน้านี้<?php endif ?>
    <?php foreach (array_slice($rows, 0, 8) as $row): ?>
        <form method="post" action="<?= base_url('Admin/NewYear2570/' . $row['id']) ?>" class="card p-3 mb-3">
            <?= csrf_field() ?>
            <strong><?= $row['approved'] ? 'เผยแพร่แล้ว' : 'รอตรวจสอบ' ?></strong>
            <p class="text-break"><?= nl2br(esc($row['message'])) ?></p>
            <?php if ($row['picture']): ?>
                <a href="<?= esc($row['picture'], 'attr') ?>" target="_blank" rel="noopener">
                    <img class="img-fluid mb-3" loading="lazy" alt="ภาพคำอวยพร" src="<?= esc($row['thumbnail'] ?? $row['picture'], 'attr') ?>">
                </a>
            <?php endif ?>
            <div>
                <?php if (!empty($row['local'])): ?>
                    <button class="btn btn-primary" name="action" value="sync">ย้ายภาพสำรองไป skj.nsnpao.go.th</button>
                <?php endif ?>
                <?php if (!$row['approved']): ?>
                    <button class="btn btn-success" name="action" value="approve">อนุมัติ</button>
                <?php endif ?>
                <button class="btn btn-outline-danger" name="action" value="delete" onclick="return confirm('ลบคำอวยพรนี้หรือไม่?')">ลบ</button>
            </div>
        </form>
    <?php endforeach ?>
    <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">ก่อนหน้า</a><?php endif ?>
    <?php if (count($rows) > 8): ?><a href="?page=<?= $page + 1 ?>">ถัดไป</a><?php endif ?>
</div>
<?= $this->endSection() ?>

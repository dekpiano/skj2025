<?= $this->extend('Admin/layout/AdminLayout') ?>

<?= $this->section('content') ?>
<style>
.festival-calendar { position: absolute; top: calc(100% + 4px); left: 0; z-index: 1050; width: 280px; max-width: min(280px, 85vw); border-radius: 8px !important; padding: 12px !important; color: #202124; font-family: Arial, sans-serif; }
.festival-calendar[hidden] { display: none; }
.festival-calendar-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
.festival-calendar-header strong { font-size: 14px; font-weight: 600; }
.festival-calendar-header .btn { min-width: 32px; min-height: 32px; width: 32px; height: 32px; padding: 0; border: 0; border-radius: 50%; background: transparent; color: #3c4043; font-size: 22px; line-height: 1; box-shadow: none; }
.festival-calendar-header .btn:hover { background: #f1f3f4; }
.festival-calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; justify-items: center; }
.festival-calendar-grid > span { display: grid; place-items: center; width: 32px; height: 30px; font-size: 12px; }
.festival-calendar-grid .btn { display: grid; place-items: center; min-width: 32px; min-height: 32px; width: 32px; height: 32px; padding: 0; border: 0; border-radius: 50%; font-size: 13px; box-shadow: none; }
.festival-calendar-grid .btn-light { background: transparent; color: #202124; }
.festival-calendar-grid .btn-light:hover { background: #e8f0fe; }
.festival-calendar-button { position: relative; padding-right: 2.5rem; }
.festival-calendar-button::after { content: '📅'; position: absolute; right: .8rem; top: 50%; transform: translateY(-50%); }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">ตั้งค่า /</span> ระบบเว็บไซต์</h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header"><i class="bx bx-cog me-2"></i>การตั้งค่าเทศกาลและธีม</h5>
                <div class="card-body">
                    <div class="border rounded p-3 mb-4">
                        <h6 class="fw-bold mb-2">ธีมเทศกาลปีใหม่</h6>
                        <?php foreach ($settings as $setting): ?>
                            <?php if ($setting['setting_name'] === 'festival_theme'): ?>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input setting-toggle" type="checkbox" id="festival-theme-toggle" data-id="<?= esc($setting['setting_id'], 'attr') ?>" <?= $setting['setting_value'] === 'on' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="festival-theme-toggle"><?= $setting['setting_value'] === 'on' ? 'เปิดใช้งาน' : 'ปิดใช้งาน' ?></label>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <h6 class="fw-bold mb-2">ตั้งเวลาเปิด–ปิดอัตโนมัติ</h6>
                        <p class="text-muted small">เมื่อเปิดตั้งเวลา ธีมจะแสดงเฉพาะช่วงที่กำหนด และสวิตช์ธีมเทศกาลต้องเปิดอยู่ (เวลาไทย)</p>
                        <p class="small">สถานะธีมขณะนี้: <strong><?= $festivalActive ? 'กำลังแสดง' : 'ไม่แสดง' ?></strong></p>
                        <form id="festival-schedule-form">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="festival-schedule-enabled" <?= !empty($festivalSchedule['enabled']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="festival-schedule-enabled">ใช้การตั้งเวลา</label>
                            </div>
                            <div class="row g-3 align-items-end">
                                <?php foreach (['start' => 'เริ่มแสดง', 'end' => 'สิ้นสุดการแสดง'] as $key => $label): ?>
                                <?php $saved = $festivalSchedule[$key] ?? ''; ?>
                                <div class="col-md-4 festival-date" data-saved="<?= esc($saved, 'attr') ?>">
                                    <label class="form-label" for="festival-<?= $key ?>-date"><?= esc($label) ?></label>
                                    <div class="position-relative mb-2">
                                        <button class="form-control text-start festival-calendar-button" type="button" id="festival-<?= $key ?>-date" aria-expanded="false">เลือกวันที่ (พ.ศ.)</button>
                                        <div class="festival-calendar border rounded shadow bg-white p-3" hidden></div>
                                    </div>
                                    <input class="form-control festival-time" type="time" aria-label="เวลา <?= esc($label, 'attr') ?>">
                                </div>
                                <?php endforeach; ?>
                                <div class="col-md-4"><button class="btn btn-primary" type="submit">บันทึกเวลา</button></div>
                            </div>
                        </form>
                    </div>
                    <?php foreach ($settings as $setting): ?>
                        <?php if (in_array($setting['setting_name'], ['festival_theme', 'welcome_modal_images', 'welcome_modal_items'], true)) continue; ?>
                        <div class="border rounded p-3 mb-3">
                            <h6 class="fw-bold mb-1"><?= esc($setting['setting_name']) ?></h6>
                            <p class="text-muted small"><?= esc($setting['setting_description']) ?></p>
                            <input type="text" class="form-control setting-input" data-id="<?= esc($setting['setting_id'], 'attr') ?>" value="<?= esc($setting['setting_value'], 'attr') ?>">
                            <?php if (!empty($setting['updated_at'])): ?><small class="text-muted d-block mt-2">อัปเดตล่าสุด: <?= esc(date('d/m/Y H:i', strtotime($setting['updated_at']))) ?></small><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Future expansion section -->
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="bx bx-bulb me-2"></i>ข้อมูลเพิ่มเติม</h5>
                    <p class="card-text">
                        ระบบการตั้งค่านี้ถูกออกแบบมาเพื่อรองรับการขยายตัวในอนาคต คุณสามารถเพิ่มการตั้งค่าอื่นๆ เช่น 
                        ข้อความวิ่งหน้าเว็บ, การประกาศฉุกเฉิน หรือการเปลี่ยนสีธีมหลักของเว็บไซต์ได้จากหน้านี้
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    const thaiMonths = ['มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
    $('.festival-date').each(function() {
        const group = $(this);
        const match = String(group.attr('data-saved') || '').match(/^(\d{4})-(\d{2})-(\d{2})T(\d{2}:\d{2})$/);
        let selected = match ? new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3])) : null;
        let displayed = selected ? new Date(selected.getFullYear(), selected.getMonth(), 1) : new Date(new Date().getFullYear(), new Date().getMonth(), 1);
        const button = group.find('.festival-calendar-button');
        const calendar = group.find('.festival-calendar');
        if (match) group.find('.festival-time').val(match[4]);
        function displaySelection() {
            button.text(selected ? `${selected.getDate()} ${thaiMonths[selected.getMonth()]} ${selected.getFullYear() + 543}` : 'เลือกวันที่ (พ.ศ.)');
            group.data('selected-date', selected);
        }
        function renderCalendar() {
            const year = displayed.getFullYear(), month = displayed.getMonth();
            calendar.empty().append(`<div class="festival-calendar-header"><button type="button" class="btn calendar-prev" aria-label="เดือนก่อน">‹</button><strong>${thaiMonths[month]} ${year + 543}</strong><button type="button" class="btn calendar-next" aria-label="เดือนถัดไป">›</button></div>`);
            const grid = $('<div class="festival-calendar-grid"></div>');
            ['อา','จ','อ','พ','พฤ','ศ','ส'].forEach(day => grid.append($('<span class="text-center small text-muted"></span>').text(day)));
            for (let i = 0; i < new Date(year, month, 1).getDay(); i++) grid.append('<span></span>');
            for (let day = 1; day <= new Date(year, month + 1, 0).getDate(); day++) {
                const active = selected && selected.getFullYear() === year && selected.getMonth() === month && selected.getDate() === day;
                const dayButton = $('<button type="button" class="btn btn-sm"></button>').addClass(active ? 'btn-primary' : 'btn-light').text(day);
                dayButton.on('click', function() { selected = new Date(year, month, day); displaySelection(); calendar.prop('hidden', true); button.attr('aria-expanded', 'false').trigger('focus'); });
                grid.append(dayButton);
            }
            calendar.append(grid);
            calendar.find('.calendar-prev').on('click', (event) => { event.stopPropagation(); displayed = new Date(year, month - 1, 1); renderCalendar(); });
            calendar.find('.calendar-next').on('click', (event) => { event.stopPropagation(); displayed = new Date(year, month + 1, 1); renderCalendar(); });
        }
        button.on('click', function() { const opening = calendar.prop('hidden'); $('.festival-calendar').prop('hidden', true); $('.festival-calendar-button').attr('aria-expanded', 'false'); if (opening) { renderCalendar(); calendar.prop('hidden', false); button.attr('aria-expanded', 'true'); } });
        displaySelection();
    });
    $(document).on('click', function(event) {
        if (!$(event.target).closest('.festival-date').length) {
            $('.festival-calendar').prop('hidden', true);
            $('.festival-calendar-button').attr('aria-expanded', 'false');
        }
    }).on('keydown', function(event) {
        if (event.key === 'Escape') {
            const openButton = $('.festival-calendar-button[aria-expanded="true"]');
            $('.festival-calendar').prop('hidden', true);
            openButton.attr('aria-expanded', 'false').trigger('focus');
        }
    });
    function festivalDateValue(group) {
        const date = group.data('selected-date');
        const time = group.find('.festival-time').val();
        if (!date || !time) return '';
        return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}T${time}`;
    }
    $('#festival-schedule-form').on('submit', function(event) {
        event.preventDefault();
        const form = $(this);
        const button = form.find('button[type="submit"]');
        const enabled = $('#festival-schedule-enabled').is(':checked');
        const start = festivalDateValue($('.festival-date').eq(0));
        const end = festivalDateValue($('.festival-date').eq(1));
        if (enabled && (!start || !end)) {
            Swal.fire({ icon: 'error', title: 'วันที่ไม่ถูกต้อง', text: 'กรุณาระบุวัน เดือน ปี พ.ศ. และเวลาให้ครบถ้วน' });
            return;
        }
        button.prop('disabled', true);
        $.ajax({
            url: '<?= base_url('Admin/Settings/FestivalSchedule') ?>',
            method: 'POST',
            data: { enabled: enabled ? '1' : '0', start: start, end: end },
            success: function(response) { Swal.fire({ icon: 'success', title: 'บันทึกแล้ว', text: response.message }).then(() => window.location.reload()); },
            error: function(xhr) { Swal.fire({ icon: 'error', title: 'บันทึกไม่สำเร็จ', text: xhr.responseJSON?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์' }); },
            complete: function() { button.prop('disabled', false); }
        });
    });
    // Handle Toggle Switch
    $('.setting-toggle').on('change', function() {
        const isChecked = $(this).is(':checked');
        const status = isChecked ? 'on' : 'off';
        const id = $(this).data('id');
        const label = $(this).next('label');
        const checkbox = $(this);

        $.ajax({
            url: '<?= base_url('Admin/Settings/Update') ?>',
            method: 'POST',
            data: { id: id, value: status },
            success: function(response) {
                if (response.status === 'success') {
                    label.text(isChecked ? 'เปิดใช้งาน' : 'ปิดใช้งาน');
                    Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'ผิดพลาด!', text: response.message });
                    checkbox.prop('checked', !isChecked);
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'ผิดพลาด!', text: 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์' });
                checkbox.prop('checked', !isChecked);
            }
        });
    });

    // Handle Text Input Blur (Optional Auto-save for other settings)
    $('.setting-input').on('blur', function() {
        const val = $(this).val();
        const id = $(this).data('id');
        
        // Only save if value changed (you could add original value tracking here)
        $.ajax({
            url: '<?= base_url('Admin/Settings/Update') ?>',
            method: 'POST',
            data: { id: id, value: val },
            success: function(response) {
                if (response.status === 'success') {
                    // Success toast or subtle feedback
                }
            }
        });
    });
});
</script>
<?= $this->endSection() ?>


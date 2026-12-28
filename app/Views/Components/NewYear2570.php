<link rel="stylesheet" href="<?= base_url('assets/css/newyear2570.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/newyear2570.css') ?>">
<dialog id="ny2570" aria-labelledby="nyTitle">
    <canvas aria-hidden="true"></canvas>
    <div class="nyStage">
        <div class="nyTitle" id="nyTitle">
            <small>✦　 HAPPY NEW YEAR 　✦</small>
            สวัสดีปีใหม่
            <strong aria-label="2570"><span>2</span><span>5</span><span>7</span><span>0</span></strong>
        </div>
        <div class="nyGlobe">
            <div class="nyGlass"></div>
            <div class="nyArtwork">
            <img data-src="<?= base_url('assets/newyear2570.webp') ?>" alt="ลูกแก้วโรงเรียนสวนกุหลาบวิทยาลัย (จิรประวัติ) นครสวรรค์ และนักเรียนโบกมือต้อนรับ">
            </div>
        </div>
        <div class="nyActions">
            <div aria-live="polite">ขอให้ปีนี้เต็มไปด้วยรอยยิ้มและความสุข</div>
            <button type="button" id="nyGift" autofocus aria-haspopup="dialog" aria-controls="nyPresent">
                <svg aria-hidden="true" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">
                    <rect x="2" y="8" width="20" height="4" rx="1"/>
                    <path d="M4 12v9h16v-9M12 8v13M12 8C2 8 5 0 9 3Q11 4 12 8C22 8 19 0 15 3Q13 4 12 8Z"/>
                </svg>
                เปิดของขวัญรับคำอวยพร
            </button>
            <button id="nyEnter">เข้าสู่เว็บไซต์　→</button>
        </div>
    </div>
    <dialog id="nyPresent" aria-labelledby="nyWishTitle" aria-describedby="nyWish">
        <div class="nyParcel">
            <div class="nyCard">
                <div id="nyWishTitle">✦ คำอวยพรปีใหม่ 2570 ✦</div>
                <div id="nyWish"></div>
            </div>
            <div class="nyBox" aria-hidden="true">SKJ</div>
            <div class="nyLid" aria-hidden="true"></div>
        </div>
        <button type="button" id="nyShare" autofocus>เขียนคำอวยพร · ดูการ์ดจากทุกคน</button>
        <button type="button" id="nyClose">ปิดกล่องของขวัญ</button>
    </dialog>
    <dialog id="nyWall" aria-labelledby="nyWallTitle">
        <button type="button" id="nyBack" aria-label="ปิดกระดาน">×</button>
        <div id="nyWallTitle">ส่งความสุขถึงกัน 2570</div>
        <form action="<?= base_url('NewYear2570') ?>" method="post" enctype="multipart/form-data">
            <textarea name="message" maxlength="300" placeholder="เขียนคำอวยพรถึงทุกคน…" aria-label="คำอวยพร" rows="3"></textarea>
            <label>แนบภาพการ์ด JPG / PNG ไม่เกิน 5 MB
                <input type="file" name="picture" accept="image/jpeg,image/png">
            </label>
            <p>ข้อความและภาพที่ผ่านเงื่อนไขจะเผยแพร่สู่สาธารณะทันที โปรดใช้คำสุภาพและงดข้อมูลส่วนตัว</p>
            <button type="submit" disabled>ส่งคำอวยพร</button>
            <div role="status"></div>
        </form>
        <h3>คำอวยพรจากทุกคน</h3>
        <label for="nySearch">ค้นหาคำอวยพร</label>
        <input type="search" id="nySearch" maxlength="100" placeholder="พิมพ์คำที่ต้องการค้นหา">
        <nav id="nyPages" aria-label="หน้าคำอวยพร">
            <button type="button" id="nyPrev" disabled>‹ ก่อนหน้า</button>
            <span id="nyPageNumber">หน้า 1</span>
            <button type="button" id="nyNext" hidden>ถัดไป ›</button>
        </nav>
        <div id="nyPosts"></div>
    </dialog>
</dialog>
<script src="<?= base_url('assets/js/newyear2570.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/newyear2570.js') ?>"></script>

<style>
.skj-page-header.header-news {
    margin: 0;
    padding: 90px 0 80px;
    border-radius: 0;
    background-attachment: scroll;
}
.skj-page-header.header-news::before {
    background: linear-gradient(110deg,#103e89c9,#2c579990 56%,#ac396988);
}
.news-hub { position: relative; z-index: 2; margin: -32px auto 72px; color: #1a2a4d; }
.news-hub [hidden] { display: none !important; }
.news-hub form {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: 680px;
    margin: auto;
    padding: 9px 12px 9px 22px;
    background: white;
    border-radius: 36px;
    box-shadow: 0 8px 28px #17326024;
}
.news-hub form:focus-within { outline: 2px solid #249ffd; }
.news-hub input { flex: 1; width: 0; border: none; outline: none; font-size: 1.05rem; }
.news-hub button, .hub-action {
    border: 1px solid #cbd8eb;
    background: white;
    color: #1a2a4d;
    border-radius: 14px;
    padding: 10px 18px;
    font-weight: 600;
}
.news-hub button:is(:hover,[aria-pressed=true]), .news-hub form button, .hub-action {
    background: #096bd7;
    color: white;
    border-color: transparent;
}
.news-hub form button { border-radius: 30px; }
#suggestions-list { top: 105%; left: 0; max-height: 42vh; overflow: auto; box-shadow: 0 12px 30px #142c5522; }
.hub-filters { display: flex; justify-content: safe center; gap: 10px; overflow-x: auto; white-space: nowrap; padding: 28px 2px; }
.hub-heading { display: flex; align-items: center; gap: 6px; margin: 30px 0 18px; }
.hub-heading h2 { margin: 0 auto 0 0; padding-left: 12px; border-left: 6px solid #fb7e9c; font-size: clamp(1.4rem,3vw,2rem); color: inherit; }
.hub-heading button { padding: 9px 13px; }
.hub-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 22px; align-items: start; }
.hub-grid.is-list { grid-template-columns: minmax(0,1fr); }
.hub-story {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #dbe5f1;
    border-radius: 20px;
    background: white;
    box-shadow: 0 6px 22px #2035650d;
    color: #172a50;
}
.hub-story:hover { color: #075ebf; }
.hub-story img { width: 100%; aspect-ratio: 16/9; object-fit: cover; background: #eaf4ff; }
.hub-story.is-notice img { object-fit: contain; }
.hub-body { flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: flex-start; gap: 10px; padding: 20px; }
.hub-tag { background: #e3f2ff; color: #0758a8; border-radius: 10px; padding: 3px 10px; font-size: .9rem; }
.hub-tag.pinned { color: #a21950; background: #ffe1ed; }
.hub-story h3 { color: inherit; font-size: 1.2rem; margin: 0; line-height: 1.55; overflow-wrap: anywhere; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 3; overflow: hidden; }
.hub-meta { margin-top: auto; display: flex; flex-wrap: wrap; gap: 4px 15px; color: #52617c; font-size: .9rem; }
#hubFeatured .hub-story { display: grid; grid-template-columns: 52% 48%; background: linear-gradient(120deg,#fff,#e3f3ff 82%,#ffedf5); }
#hubFeatured img { height: 100%; min-height: 0; }
#hubFeatured .hub-body { justify-content: center; padding: clamp(20px,3vw,44px); gap: 16px; }
#hubFeatured h3 { font-size: clamp(1.4rem,2.2vw,2rem); line-height: 1.4; -webkit-line-clamp: 4; }
#hubFeatured .hub-meta { margin: 0; }
.is-list .hub-story { display: grid; grid-template-columns: min(26%,240px) 1fr; }
.is-list img { height: 100%; }
@media(max-width:767px) {
    #hubFeatured .hub-story { grid-template-columns: minmax(0,1fr); }
    .hub-grid { grid-template-columns: minmax(0,1fr); }
    .hub-filters { padding: 20px 2px; }
    .hub-body { padding: 14px; }
    .is-list h3 { font-size: 1rem; }
    .is-list .hub-meta span:last-child { display: none; }
    .news-hub form { padding-left: 14px; gap: 8px; }
}
@media(prefers-reduced-motion:no-preference) {
    .hub-story { animation: hub-enter .4s ease-out; transition: transform .25s, box-shadow .25s; }
    .hub-story:hover { transform: translateY(-4px); box-shadow: 0 14px 32px #2362af24; }
}
@keyframes hub-enter { from { opacity: 0; translate: 0 12px; } }
.hub-grid:not(.is-list) > .hub-story > img { height: auto; aspect-ratio: auto; }
.hub-grid .hub-story.is-portrait, #hubFeatured .hub-story.is-portrait {
    display: grid;
    grid-template-columns: 36% minmax(0,1fr);
    background: linear-gradient(115deg,#e6f4ff,#fff 60%,#fff4f9);
}
.hub-poster { position: relative; align-self: center; cursor: zoom-in; }
.hub-poster i { position: absolute; right: 12px; bottom: 12px; padding: 8px 12px; background: #132d55dc; color: white; border-radius: 50%; }
.hub-story .hub-poster img, #hubFeatured .hub-poster img {
    display: block; width: 100%; height: auto; aspect-ratio: auto;
}
.hub-copy { display: flex; align-items: center; color: inherit; min-width: 0; }
.hub-copy .hub-body { padding: clamp(18px,3vw,42px); gap: 16px; }
.hub-copy h3 { font-size: clamp(1.25rem,2vw,1.8rem); }
.hub-copy p { color: #445672; line-height: 1.8; margin: 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
.hub-copy .hub-meta { margin: 0; }
@media(min-width:768px) {
    .hub-grid:not(.is-list) { align-items: stretch; grid-auto-rows: 1fr; }
    .hub-grid:not(.is-list) > .hub-story > img { aspect-ratio: 2 / 1; object-fit: cover; }
    .hub-grid:not(.is-list) .is-portrait { container-type: size; grid-template-columns: auto minmax(0,1fr); }
    .hub-grid:not(.is-list) .hub-poster {
        align-self: stretch;
        width: min(58cqw, calc(100cqh * var(--poster-ratio)));
    }
    .hub-grid:not(.is-list) .hub-poster img { position: absolute; inset: 0; height: 100%; object-fit: contain; }
    .hub-grid:not(.is-list) > .hub-story { min-height: clamp(300px,36vw,480px); }
    .hub-grid:not(.is-list) .hub-copy .hub-body { padding: 16px; gap: 10px; }
    .hub-grid:not(.is-list) .hub-copy h3 { font-size: 1.12rem; }
    .hub-grid:not(.is-list) .hub-copy p { font-size: .94rem; -webkit-line-clamp: 2; }
    .hub-grid:not(.is-list) .hub-action { padding: 7px 12px; font-size: .93rem; }
}
@media(min-width:768px) and (max-width:1199px) {
    .hub-grid:not(.is-list) > .hub-story { min-height: 270px; }
    .hub-grid:not(.is-list) > .hub-story > img { aspect-ratio: 2.15; }
    .hub-grid:not(.is-list) > .hub-story > .hub-body { padding: 12px; gap: 6px; }
    .hub-grid:not(.is-list) > .hub-story > .hub-body h3 { font-size: 1rem; -webkit-line-clamp: 2; }
    .hub-grid:not(.is-list) .hub-meta span:last-child { display: none; }
    .hub-grid:not(.is-list) .hub-copy p, .hub-grid:not(.is-list) .hub-copy .hub-action { display: none; }
    .hub-grid:not(.is-list) .hub-copy .hub-body { padding: 12px; }
    .hub-grid:not(.is-list) .hub-copy h3 { font-size: 1rem; }
}
@media(max-width:767px) {
    .hub-grid .hub-story.is-portrait, #hubFeatured .hub-story.is-portrait { grid-template-columns: minmax(0,1fr); }
}
</style>
<div class="skj-page-header header-news">
    <h1>ข่าวประชาสัมพันธ์</h1>
</div>
<section class="container news-hub">
    <form method="get" action="<?= base_url('News') ?>" id="searchForm" autocomplete="off">
        <i class="bi bi-search text-primary fs-5"></i>
        <input type="search" id="searchInput" name="search" value="<?= esc($search) ?>" placeholder="ค้นหาข่าวหรือประกาศ" aria-label="ค้นหาข่าวหรือประกาศ">
        <button type="submit">ค้นหา</button>
        <div id="suggestions-list" class="list-group position-absolute w-100"></div>
    </form>
    <div class="hub-filters" aria-label="หมวดหมู่ข่าว">
        <?php foreach ([''=>'ทั้งหมด','ข่าวประชาสัมพันธ์'=>'ประชาสัมพันธ์','ประกาศ'=>'ประกาศ','รับสมัครนักเรียน'=>'รับสมัครนักเรียน','ข่าวกิจกรรม'=>'กิจกรรม','ข่าวรางวัล'=>'ผลงาน'] as $value => $label): ?>
            <button data-category="<?= esc($value) ?>" aria-pressed="<?= $value === '' ? 'true' : 'false' ?>"><?= esc($label) ?></button>
        <?php endforeach; ?>
    </div>
    <div id="hubFeatured"></div>
    <div class="hub-heading">
        <h2>ข่าวล่าสุด</h2>
        <button aria-label="แบบการ์ด" aria-pressed="true" data-layout="grid"><i class="bi bi-grid-fill"></i></button>
        <button aria-label="แบบรายการ" aria-pressed="false" data-layout="list"><i class="bi bi-list-ul"></i></button>
    </div>
    <div class="hub-grid" id="grid"></div>
    <div class="text-center mt-4">
        <p id="hubStatus" role="status"></p>
        <button id="hubMore" hidden>โหลดข่าวเพิ่มเติม</button>
    </div>
</section>

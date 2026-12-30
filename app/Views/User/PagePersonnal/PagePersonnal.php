<?php
$director = null;
$deputies = [];
$heads = [];
$subheads = [];
$others = [];

foreach ($Pers as $p) {
    if ($p->pers_position === "posi_001") {
        $director = $p;
    } elseif ($p->pers_position === "posi_002") {
        $deputies[] = $p;
    } elseif (
        (!empty($p->pers_groupleade) && strpos($p->pers_groupleade, 'หัวหน้า') !== false && strpos($p->pers_groupleade, 'รอง') === false) ||
        (!empty($p->work_name) && strpos($p->work_name, 'หัวหน้ากลุ่ม') !== false && strpos($p->work_name, 'รอง') === false)
    ) {
        $heads[] = $p;
    } elseif (
        (!empty($p->pers_groupleade) && strpos($p->pers_groupleade, 'รอง') !== false) ||
        (!empty($p->work_name) && strpos($p->work_name, 'รองหัวหน้า') !== false)
    ) {
        $subheads[] = $p;
    } elseif ($p->pers_status == "กำลังใช้งาน") {
        $others[] = $p;
    }
}
$title = $page_title_th ?? '';
if (!$title) {
    $title = str_replace('-', ' ', urldecode($uri->getSegment(3)));
    if (!$title && $uri->getSegment(2) === 'Executive') $title = 'ผู้บริหารสถานศึกษา';
}

$sections = [
    [$director ? [$director] : [], 'ผู้อำนวยการ', true],
    [$deputies, 'รองผู้อำนวยการ', false],
    [$heads, 'หัวหน้ากลุ่มสาระ', true],
    [$subheads, 'รองหัวหน้ากลุ่มสาระ', false],
    [$others, '', false],
];
$total = array_sum(array_map('count', array_column($sections, 0)));
$networks = [
    'facebook' => ['Facebook', 'facebook-f'],
    'instagram' => ['Instagram', 'instagram'],
    'twitter' => ['Twitter', 'twitter'],
    'line' => ['Line', 'line'],
    'youtube' => ['YouTube', 'youtube'],
];
?>
<style>
.skj-page-header.header-personnel {
    padding: 90px 0 72px;
    margin-bottom: 0;
    background-attachment: scroll;
    border-radius: 0 0 50% 50% / 0 0 12% 12%;
}
.skj-page-header.header-personnel::before {
    background: linear-gradient(110deg, #0c3479cc, #1a2a4d99 52%, #fb7e9c80);
}
.staff {
    --ink: #1a2a4d;
    --blue: #0969c9;
    --gap: clamp(12px, 2vw, 26px);
    position: relative;
    z-index: 2;
    margin: -30px auto 64px;
    text-align: center;
    color: var(--ink);
}
.staff [hidden] { display: none !important; }
.staff-search {
    display: flex;
    align-items: center;
    gap: 14px;
    max-width: 600px;
    margin: 0 auto 32px;
    padding: 0 22px;
    height: 60px;
    background: white;
    border-radius: 32px;
    box-shadow: 0 6px 24px #1a2a4d26;
    color: var(--blue);
    font-size: 1.25rem;
}
.staff-search:focus-within { outline: 3px solid #249ffd; }
.staff-search input {
    width: 100%;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    color: var(--ink);
    font-size: 1rem;
}
.staff h2 {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    color: inherit;
    font-size: clamp(1.45rem, 3vw, 2.6rem);
    line-height: 1.4;
    overflow-wrap: anywhere;
}
.staff h2::before, .staff h2::after {
    content: "";
    flex: 0 0 min(6vw, 64px);
    height: 4px;
    background: #fb7e9c;
    border-radius: 4px;
}
.staff h2::after { background: #249ffd; }
.staff-count { margin-bottom: 30px; font-size: 1.1rem; }
.staff-count i, .staff-position { color: var(--blue); }
.staff-row {
    --columns: 4;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: var(--gap);
    margin-bottom: var(--gap);
}
.staff-card {
    width: calc((100% + var(--gap)) / var(--columns) - var(--gap));
    overflow: hidden;
    border: 1px solid #dbe9f7;
    border-radius: 24px;
    box-shadow: 0 10px 28px -12px #244a8138;
    background: white;
    overflow-wrap: anywhere;
}
.staff-portrait, .staff-lead {
    background:
        radial-gradient(ellipse 105% 90% at 90% 115%, transparent 76%, #fbacce99 76.3% 79%, transparent 79.3%),
        radial-gradient(ellipse 115% 100% at 100% 115%, transparent 78%, #79c9ff88 78.3% 82%, transparent 82.3%),
        linear-gradient(135deg, #a9ddff, #e7f6ff 65%, #bce5ff);
}
.staff-portrait { aspect-ratio: 1; overflow: hidden; }
.staff-portrait img { width: 100%; height: 100%; object-fit: contain; object-position: bottom; display: block; }
.staff-info { padding: 18px 10px; }
.staff-info h3 { font-size: clamp(1rem, 1.5vw, 1.35rem); line-height: 1.45; color: inherit; margin: 0 0 4px; }
.staff-role {
    display: inline-block;
    background: linear-gradient(110deg, #075fb4, #4655bd);
    color: white;
    padding: 5px 16px;
    border-radius: 24px;
    margin-bottom: 10px;
    box-shadow: 0 5px 14px #234fba30;
}
.staff-lead { width: min(100%, 760px); display: grid; grid-template-columns: 40% 60%; align-items: center; }
.staff-lead .staff-portrait { background: none; align-self: end; width: 100%; }
.staff-lead h3 { font-size: clamp(1.25rem, 2.5vw, 2rem); }
.staff-lead .staff-position { font-size: 1.15rem; }
.staff-info a { display: inline-grid; place-items: center; width: 36px; height: 36px; margin-top: 6px; color: var(--blue); }
.staff-info a:hover { color: var(--ink); }
@media (max-width: 991px) { .staff-row { --columns: 3; } }
@media (max-width: 767px) { .staff-row { --columns: 2; } }
@media (max-width: 575px) {
    .staff-lead { grid-template-columns: 42% 58%; }
    .staff-lead .staff-portrait { aspect-ratio: 3/4; }
    .staff-lead h3 { font-size: 1.08rem; }
    .staff-position, .staff-lead .staff-position, .staff-role { font-size: .88rem; }
    .staff-info { padding: 12px 6px; }
    .staff h2 { gap: 8px; }
}
@media (max-width: 359px) { .staff-row { --columns: 1; } }
.staff-search {
    background: #ffffffed;
    backdrop-filter: blur(16px);
    border: 1px solid #ffffff;
}
.staff-search:focus-within { box-shadow: 0 10px 32px #249ffd33; }
.staff-portrait, .staff-lead { position: relative; isolation: isolate; }
.staff-portrait::before {
    content: "";
    position: absolute;
    inset: 9% 8% auto;
    aspect-ratio: 1;
    border-radius: 50%;
    background: linear-gradient(145deg, #ffffff99, #ffffff00 75%);
    border: 1px solid #ffffff80;
    z-index: -1;
}
.staff-lead {
    background:
        radial-gradient(ellipse at 98% 105%, #ffd6e6, transparent 40%),
        linear-gradient(115deg, #9bd7ff, #edf8ff 55%, #fff7fb);
}
.staff-lead::after {
    content: "";
    position: absolute;
    z-index: -1;
    inset: 65% -15% -75% 34%;
    border-radius: 50%;
    border: 1px solid white;
    box-shadow: 0 -10px #ffffff50, 0 -18px #ffffff40;
    transform: rotate(-12deg);
}
@media (prefers-reduced-motion: no-preference) {
    .staff-search { animation: staff-rise .5s ease-out; transition: box-shadow .25s; }
    .staff-card.is-arriving { animation: staff-rise .48s cubic-bezier(.2,.75,.3,1) backwards; }
    .staff-card.is-arriving:nth-child(4n+2) { animation-delay: 60ms; }
    .staff-card.is-arriving:nth-child(4n+3) { animation-delay: 120ms; }
    .staff-card.is-arriving:nth-child(4n) { animation-delay: 180ms; }
    .staff-lead.is-arriving::after { animation: staff-wave 1.4s ease-out; }
}
@keyframes staff-rise {
    from { opacity: 0; translate: 0 18px; }
    to { opacity: 1; translate: 0 0; }
}
@keyframes staff-wave {
    from { transform: translateY(24px) rotate(-5deg); }
}
@media (hover: hover) and (prefers-reduced-motion: no-preference) {
    .staff-card { transition: transform .3s, box-shadow .3s, border-color .3s; }
    .staff-portrait img, .staff-portrait::before { transition: transform .45s ease; transform-origin: bottom; }
    .staff-card:is(:hover, :focus-within) {
        transform: translateY(-6px);
        box-shadow: -6px 16px 32px -12px #249ffd55, 8px 14px 28px -14px #fb7e9c55;
        border-color: #95d2ff;
    }
    .staff-card:hover img { transform: scale(1.04); }
    .staff-card:hover .staff-portrait::before { transform: scale(1.16); }
}
</style>
<div class="skj-page-header header-personnel wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="slideInDown mb-3">บุคลากร</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">หน้าแรก</a></li>
                <li class="breadcrumb-item active" aria-current="page">บุคลากร</li>
            </ol>
        </nav>
    </div>
</div>
<section class="container staff">
    <label class="staff-search">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" id="personnelSearch" aria-label="ค้นหาชื่อหรือตำแหน่ง" placeholder="ค้นหาชื่อหรือตำแหน่ง">
    </label>
    <h2><?= esc($title ?: 'บุคลากร') ?></h2>
    <p class="staff-count" role="status"><i class="bi bi-people me-2"></i>บุคลากร <span id="personnelCount"><?= $total ?></span> คน</p>
    <?php foreach ($sections as [$people, $role, $featured]): ?>
        <?php if (!$people) continue; ?>
        <div class="staff-row">
            <?php foreach ($people as $person):
                $name = $person->pers_prefix . $person->pers_firstname . ' ' . $person->pers_lastname;
                $position = $person->posi_name ?? '';
                $work = $person->work_name ?? '';
                $academic = $person->pers_academic ?? '';
                $label = $featured && $position ? $position : ($work ?: $position);
                $photo = !empty($person->pers_img)
                    ? 'https://personnel.skj.ac.th/uploads/admin/Personnal/' . $person->pers_img
                    : base_url('uploads/presonnal/man.png');
                $keywords = implode(' ', [$name, $role, $position, $work, $academic, $person->pers_groupleade ?? '']);
            ?>
                <article class="staff-card<?= $featured ? ' staff-lead' : '' ?>" data-name="<?= esc($keywords) ?>">
                    <div class="staff-portrait">
                        <img src="<?= esc($photo) ?>" alt="<?= esc($name) ?>" loading="lazy">
                    </div>
                    <div class="staff-info">
                        <?php if ($role): ?><span class="staff-role"><?= esc($role) ?></span><?php endif; ?>
                        <h3><?= esc($name) ?></h3>
                        <div class="staff-position"><?= esc(trim(($label === $role ? '' : $label) . ' ' . $academic)) ?></div>
                        <?php foreach ($networks as $key => [$network, $icon]):
                            $link = $person->{'pers_' . $key} ?? '';
                            if (!$link) continue;
                            if ($key === 'line') $link = 'https://line.me/ti/p/~' . $link;
                            if (!preg_match('~^https?://~i', $link)) continue;
                        ?>
                            <a href="<?= esc($link) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($network . ' ' . $name) ?>"><i class="fab fa-<?= $icon ?>"></i></a>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    <p id="noResults" <?= $total ? 'hidden' : '' ?>>ไม่พบข้อมูลบุคลากร</p>
</section>
<script>
    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const reveal = new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                entry.target.classList.add('is-arriving');
                reveal.unobserve(entry.target);
            }
        });
        document.querySelectorAll('.staff-card').forEach(card => reveal.observe(card));
    }

    document.getElementById('personnelSearch').addEventListener('input', function () {
        const query = this.value.trim().toLowerCase();
        let count = 0;
        document.querySelectorAll('.staff-row').forEach(row => {
            const before = count;
            row.querySelectorAll('.staff-card').forEach(card => {
                card.hidden = !card.dataset.name.toLowerCase().includes(query);
                if (!card.hidden) count++;
            });
            row.hidden = count === before;
        });
        document.getElementById('personnelCount').textContent = count;
        document.getElementById('noResults').hidden = count !== 0;
    });
</script>

<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="<?=base_url('assets/admin/assets/vendor/libs/jquery/jquery.js')?>"></script>
<script>
window.adminCsrf = { name: <?= json_encode(csrf_token()) ?>, value: <?= json_encode(csrf_hash()) ?>, header: <?= json_encode(csrf_header()) ?> };
$.ajaxPrefilter(function(options, originalOptions, xhr) {
    const url = new URL(options.url, window.location.href);
    if (url.origin === window.location.origin && !/^(GET|HEAD|OPTIONS)$/i.test(options.type)) {
        xhr.setRequestHeader(window.adminCsrf.header, window.adminCsrf.value);
    }
});
$(function() {
    $('form[method="post" i]').each(function() {
        if (!this.querySelector('input[name="' + window.adminCsrf.name + '"]')) {
            $('<input>', {type: 'hidden', name: window.adminCsrf.name, value: window.adminCsrf.value}).appendTo(this);
        }
    });
});
</script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/popper/popper.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/js/bootstrap.js')?>"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')?>"></script>

<script src="<?=base_url('assets/admin/assets/vendor/js/menu.js')?>"></script>
<!-- endbuild -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Vendors JS -->
<script src="<?=base_url('assets/admin/assets/vendor/libs/apex-charts/apexcharts.js')?>"></script>

<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/jquery.dataTables.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/datatables-bootstrap5.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/datatables.responsive.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/responsive.bootstrap5.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/datatables.checkboxes.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/datatables-buttons.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/buttons.bootstrap5.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/buttons.html5.js')?>"></script>
<script src="<?=base_url('assets/admin/assets/vendor/libs/datatables/buttons.print.js')?>"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<!-- Include the Quill library -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="https://unpkg.com/quill-image-resize-module@3.0.0/image-resize.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<!-- Main JS -->
<script>
(function() { // เพิ่ม IIFE
    const BASE_URL = "<?= base_url() ?>";
    // Expose BASE_URL to global scope if needed by other scripts
    window.BASE_URL = BASE_URL; // ทำให้ BASE_URL เข้าถึงได้จากภายนอก IIFE
})(); // ปิด IIFE
</script>
<script src="<?=base_url('assets/admin/assets/js/main.js')?>"></script>

<!-- Page JS -->
<script src="<?=base_url('assets/admin/assets/js/dashboards-analytics.js')?>"></script>

<!-- Mobile-First Interactive Handlers -->
<script>
$(document).ready(function() {
    let adminNavigationTimer = null;
    document.addEventListener('click', function(event) {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target && link.target.toLowerCase() !== '_self' || link.hasAttribute('download')) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
        let destination;
        try { destination = new URL(link.href, window.location.href); } catch (_) { return; }
        if (destination.origin !== window.location.origin || destination.pathname === window.location.pathname && destination.search === window.location.search) return;
        const adminBase = new URL("<?= base_url('Admin') ?>", window.location.href);
        if (!destination.pathname.startsWith(adminBase.pathname.replace(/\/$/, ''))) return;
        clearTimeout(adminNavigationTimer);
        adminNavigationTimer = setTimeout(function() {
            const skeleton = document.getElementById('admin-page-loading');
            const progress = document.getElementById('admin-navigation-progress');
            if (skeleton) skeleton.classList.add('is-visible');
            if (progress) { progress.style.opacity = '1'; progress.style.width = '75%'; }
        }, 140);
    });
    window.addEventListener('pageshow', function() {
        clearTimeout(adminNavigationTimer);
        const skeleton = document.getElementById('admin-page-loading');
        const progress = document.getElementById('admin-navigation-progress');
        if (skeleton) skeleton.classList.remove('is-visible');
        if (progress) { progress.style.opacity = '0'; progress.style.width = '0'; }
    });

    // Mobile Bottom Nav: Menu Drawer Toggle (triggers Sneat Sidebar)
    $('#btn-toggle-mobile-menu').on('click', function(e) {
        e.preventDefault();
        if (typeof Helpers !== 'undefined' && typeof Helpers.toggleCollapsed === 'function') {
            Helpers.toggleCollapsed();
        } else {
            $('a.layout-menu-toggle, .layout-menu-toggle a').first().trigger('click');
        }
    });

    // Handle Quick Action modal shortcuts from hash
    if (window.location.hash === '#add' && $('#ModalNews').length) {
        var modalAdd = bootstrap.Modal.getInstance(document.getElementById('ModalNews')) || new bootstrap.Modal(document.getElementById('ModalNews'));
        modalAdd.show();
    } else if (window.location.hash === '#facebook' && $('#ModalFacebook').length) {
        var modalFb = bootstrap.Modal.getInstance(document.getElementById('ModalFacebook')) || new bootstrap.Modal(document.getElementById('ModalFacebook'));
        modalFb.show();
    }
});
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>

<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?=base_url('assets/admin/assets/')?>"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title><?= $title ?? 'ระบบจัดการเว็บไซต์โรงเรียน'; ?> | ระบบจัดการเว็บไซต์โรงเรียน</title>

    <meta name="description" content="<?= $description ?? ($title ?? 'ระบบจัดการเว็บไซต์โรงเรียน'); ?>" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('uploads/logoSchool/LogoSKJ_4.png') ?>" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/vendor/fonts/boxicons.css')?>" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/vendor/css/core.css')?>" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/vendor/css/theme-default.css')?>" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/css/demo.css')?>" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')?>" />

    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/vendor/libs/apex-charts/apex-charts.css')?>" />

    <!-- Google Fonts: Prompt & Plus Jakarta Sans & Sarabun -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Prompt:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Helpers -->
    <script src="<?=base_url('assets/admin/assets/vendor/js/helpers.js')?>"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?=base_url('assets/admin/assets/js/config.js')?>"></script>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <link href="<?=base_url('assets/admin/assets/vendor/css/datatables/datatables.bootstrap5.css?v=1')?>" rel="stylesheet">
    <link href="<?=base_url('assets/admin/assets/vendor/css/datatables/buttons.bootstrap5.css')?>" rel="stylesheet">
    <link href="<?=base_url('assets/admin/assets/vendor/css/datatables/datatables.checkboxes.css')?>" rel="stylesheet">
    <link href="<?=base_url('assets/admin/assets/vendor/css/datatables/responsive.bootstrap5.css')?>" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- Modern Luxury Theme Extension (Mobile-First Enabled) -->
    <link rel="stylesheet" href="<?=base_url('assets/admin/assets/css/admin-luxury-theme.css?v=' . (file_exists(FCPATH . 'assets/admin/assets/css/admin-luxury-theme.css') ? filemtime(FCPATH . 'assets/admin/assets/css/admin-luxury-theme.css') : '1.5'))?>" />
    <link rel="stylesheet" href="<?= base_url('assets/admin/assets/css/admin-app-layout.css?v=' . (file_exists(FCPATH . 'assets/admin/assets/css/admin-app-layout.css') ? filemtime(FCPATH . 'assets/admin/assets/css/admin-app-layout.css') : '1')) ?>" />

    <style>
        /* Ensure SweetAlert2 is always on top */
        .swal2-container {
            z-index: 999999 !important;
        }
    </style>

    <script>
        // Disable CI4 Debug Toolbar Hot Reload to prevent EventSource errors in Apache/Docker
        if (document.cookie.indexOf('debug-hot-reload') !== -1) {
            document.cookie = 'debug-hot-reload=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; samesite=Lax;';
        }
    </script>

    <?= $this->renderSection('styles') ?>
    <?= $this->renderSection('css') ?>
  </head>

  <body>

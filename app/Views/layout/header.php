
<?php helper('url'); ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Dashboard Admin') ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
          href="<?= base_url('assets/vendor/overlayScrollbars/css/OverlayScrollbars.min.css') ?>">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="<?= base_url('assets/css/adminlte.min.css') ?>">

    <!-- Custom CSS -->
    <link rel="stylesheet"
          href="<?= base_url('assets/css/custom.css') ?>">

      <style>
    :root {
        --neon-blue: #38bdf8;
        --neon-glow: 0 0 14px rgba(56, 189, 248, 0.35), 0 8px 24px rgba(15, 23, 42, 0.08);
    }
    .content-wrapper {
        background: linear-gradient(180deg, #eef4ff 0%, #f8fafc 100%) !important;
    }
    .main-sidebar {
        box-shadow: 4px 0 22px rgba(15, 23, 42, 0.14) !important;
    }
    .nav-sidebar .nav-link.active {
        box-shadow: 0 0 14px rgba(56, 189, 248, 0.55) !important;
        border: 1px solid rgba(125, 211, 252, 0.7);
    }
    .small-box {
        border-radius: 16px !important;
        border: 1.5px solid rgba(56, 189, 248, 0.55);
        box-shadow: var(--neon-glow) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .small-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 20px rgba(0, 210, 255, 0.55), 0 12px 26px rgba(15, 23, 42, 0.14) !important;
    }
    .card {
        border-radius: 16px !important;
        border: 1.5px solid var(--neon-blue) !important;
        box-shadow: var(--neon-glow) !important;
    }
    .card-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%) !important;
        color: #ffffff !important;
        border-radius: 14px 14px 0 0 !important;
        border-bottom: 1.5px solid var(--neon-blue) !important;
    }
    .card-header .card-title,
    .card-header i {
        color: #ffffff !important;
    }
    .table thead th {
        background: linear-gradient(135deg, #0f172a 0%, #1e40af 70%, #2563eb 100%) !important;
        color: #ffffff !important;
        border-color: #3b82f6 !important;
    }
    .btn-primary {
        border-radius: 10px !important;
        border: 1px solid #7dd3fc !important;
        box-shadow: 0 0 12px rgba(56, 189, 248, 0.45);
        font-weight: 600;
    }
    .main-footer {
        border-top: 1.5px solid rgba(56, 189, 248, 0.45) !important;
    }
    /* Custom bentuk & warna Sidebar Blue Neon */
    .main-sidebar {
        background: linear-gradient(180deg, #071326 0%, #0f2447 55%, #172554 100%) !important;
        border-right: 1.5px solid rgba(56, 189, 248, 0.55) !important;
        box-shadow: 4px 0 24px rgba(7, 19, 38, 0.35) !important;
    }
    .brand-link {
        background: rgba(255, 255, 255, 0.03) !important;
        border-bottom: 1px solid rgba(56, 189, 248, 0.28) !important;
    }
    .user-panel {
        border-bottom: 1px solid rgba(56, 189, 248, 0.28) !important;
    }
    .user-panel .img-circle {
        border: 2px solid #38bdf8 !important;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.55);
    }
    .nav-sidebar > .nav-item {
        margin-bottom: 6px;
    }
    .nav-sidebar .nav-link {
        border-radius: 12px !important;
        padding: 0.62rem 0.9rem !important;
        color: rgba(226, 232, 240, 0.88) !important;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }
    .nav-sidebar .nav-link:hover {
        color: #ffffff !important;
        background: rgba(56, 189, 248, 0.16) !important;
        border-color: rgba(56, 189, 248, 0.45);
        transform: translateX(3px);
    }
    .nav-sidebar .nav-link.active {
        background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%) !important;
        color: #ffffff !important;
        font-weight: 600;
        border-radius: 12px !important;
        border: 1px solid #7dd3fc !important;
        box-shadow: 0 0 16px rgba(56, 189, 248, 0.65) !important;
    }
</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

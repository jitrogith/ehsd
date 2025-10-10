<?php
header("X-Frame-Options: SAMEORIGIN"); // Anti-Clickjacking
header("X-Content-Type-Options: nosniff"); // MIME sniffing protection
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload"); // HSTS (aktif hanya jika sudah pakai HTTPS)
header("Content-Security-Policy: frame-ancestors 'self';"); // Alternatif anti-clickjacking via CSP
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('zlib.output_compression', 'Off');
    header("Content-Encoding: identity");
}
header("X-Pad: " . str_repeat("0", rand(1, 50)));
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>eHSD Binamarga</title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('') ?>sbadmin2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="<?= base_url('') ?>sbadmin2/https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('') ?>sbadmin2/css/sb-admin-2.min.css" rel="stylesheet">
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">-->

</head>
<style>
    .adminehsd {
        text-transform: none !important;
        font-family: Arial, Helvetica, sans-serif !important;
    }

    #itemmaterial,
    #itemtenaga,
    #itemalat,
    #itempekerjaan,
    #itemsmkk,
    #itempengujianteknis {
        font-size: 14px;
    }

    .sidebar-div {
        border-top: 1px solid #fff;
        width: 80%;
        margin-left: 10px;
        overflow-y: auto;
    }

    .active {
        color: yellow !important;
        font-weight: 600 !important;
    }
</style>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('') ?>">
                <div class="sidebar-brand-icon rotate-n-15"></div>

                <div class="adminehsd d-none d-md-block">
                    <img id="sidebar-logo" src="<?= base_url() ?>assets/pic/logo-bm.png" alt="Logo" height="45">
                </div>
                <!--Logo untuk Tablet dan Mobile -->
                <div class="adminehsd d-block d-md-none">
                    <img src="<?= base_url() ?>assets/pic/logo-pu.jpg" alt="Logo Kecil" height="30">
                </div>
            </a>

            <!-- Nav Item - Dashboard -->
            <!--<li class="nav-item">-->
            <!--    <a class="nav-link" href="<?= base_url('') ?>">-->
            <!--        <i class="fas fa-fw fa-tachometer-alt"></i>-->
            <!--        <span>Dashboard</span></a>-->
            <!--</li>-->

            <?php $tahun_list = $this->db->get_where('hsd_tahun', ['status' => 'aktif'])->result(); ?>
            <div class="d-flex justify-content-center">
                <select id="tahun" onchange="redirectTahun()" class="form-control mt-3 ml-1 w-75" style="font-size:12px">
                    <?php foreach ($tahun_list as $t): ?>
                        <option value="<?= $t->tahun ?>"
                            <?= $this->uri->segment(1) == $t->tahun ? 'selected' : '' ?>>
                            <?= $t->tahun ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-center m-1">
                <?php if ($this->session->userdata('status') == 'admin') : ?>
                    <a href="<?= base_url('download/manual/balai') ?>"
                        class="btn btn-warning btn-sm" style="margin:5px; color:#000; margin:5px; font-size:12px">
                        Download Manual
                    </a>
                <?php endif; ?>

                <?php if ($this->session->userdata('status') == 'administrator' || $this->session->userdata('status') == 'binamarga') : ?>
                    <a href="<?= base_url('download/manual/pusat') ?>"
                        class="btn btn-warning btn-sm" style="margin:5px; color:#000; margin:5px; font-size:12px">
                        Download Manual
                    </a>
                <?php endif; ?>
            </div>


            <!--=========================== AKSES ADMIN BALAI (START)====================================-->

            <?php include 'admin_header_balai.php'; ?>

            <!--=========================== AKSES ADMIN BALAI (END)====================================-->

            <!--<?php include 'admin_header_binamarga.php'; ?>-->

            <!--=========================== AKSES ADMINISTRATOR (START)====================================-->

            <!-- Divider -->
            <hr class="sidebar-divider">
            <?php include 'admin_header_administrator.php'; ?>

            <!--=========================== AKSES ADMINISTRATOR (END)====================================-->

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <a class="navbar-brand d-flex align-items-center ml-2" href="<?= base_url() ?>">
                        <button class="btn btn-primary shadow" style="font-size:14px !important; color:white !important">
                            <?= $this->session->userdata('status') == 'administrator' ? 'Admin eHSD' :  $this->session->userdata('balai') ?>
                        </button>
                    </a>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <!--<span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin eHSD</span>-->
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $this->session->userdata('nama') ?></span>
                                <img class="img-profile rounded-circle"
                                    src="<?= base_url('') ?>sbadmin2/img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <?php $this->load->view('admin/admin_headerdropdown_view'); ?>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
                <!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
                <script>
                    function redirectTahun() {
                        var tahun = document.getElementById('tahun').value;
                        if (tahun) {
                            window.location.href = "<?= base_url(); ?>" + tahun;
                            // window.location.href = "<?= base_url(); ?>" + tahun + "/dashboard";
                        }
                    }
                </script>
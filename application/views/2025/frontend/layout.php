<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Balai - HSD Nasional</title>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      overflow-y: scroll;
    }

    .navbar-head {
      background-color: #EEAE43;
       /*background-color: #003366; */
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 5px 20px;
    }

    .footer {
      position: fixed;
      left: 0;
      bottom: 0;
      width: 100%;
      background-color: #003366;
      color: white;
      text-align: center;
      font-size: 12px;
      z-index: 100;
    }

    .navbar {
      background-color: #252F60;
      /* background-color: #fff; */
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 30px 50px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      /* border-radius: 8px; */
    }

    .navbar img {
      height: 50px;
    }

    .navbar .menu {
      display: flex;
      gap: 15px;
      font-size: 14px;
    }

    .navbar .menu a {
      color: #fff;
      /* color: #003366; */
      text-decoration: none;
      font-weight: 500;
      position: relative;
      padding-bottom: 5px;
    }

    .navbar .menu a::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 0;
      height: 1px;
      background-color: #003366;
      transition: width 0.3s;
    }

    .navbar .menu a:hover::after,
    .navbar .menu a.active::after {
      width: 100%;
      /* color: #fff; */
    }

    .container {
      max-width: 1200px;
      margin: 30px auto;
      /* background: white; */
      padding: 40px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      font-size: 14px;
      margin-bottom: 80px;
    }

    .table-wrapper {
      position: relative;
      margin-top: 20px;
    }

    .spinner {
      border: 5px solid #f3f3f3;
      border-top: 5px solid #3498db;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
    }

    .table-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.7);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 10;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-results__option {
      font-size: 14px;
    }

    .top-buttons {
      display: flex;
      justify-content: flex-start;
      margin-bottom: 10px;
    }

    .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    #loadBtn {
      border: 1px solid #000;
      font-size: 14px;
      /* color: #003366; */
      margin-bottom: 4px;
    }

    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar .menu {
        flex-direction: column;
        gap: 5px;
        margin-top: 10px;
      }

      .container {
        padding: 20px;
      }

      #balaiSelect {
        width: 100% !important;
        margin-bottom: 10px;
      }

      #loadBtn {
        width: 100%;
      }

      .top {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    /* Format angka rata kanan */
    td.number {
      text-align: right;
    }

    /* Navbar link underline on hover and active */
    .navbar-nav .nav-link {
      position: relative;
      padding-bottom: 4px;
      transition: color 0.2s;
      color: #fff !important;
    }

    .navbar-nav .nav-link::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      height: 2px;
      width: 0%;
      background-color: #fff;
      /* background-color: #003366; */
      transition: width 0.3s;
    }

    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after {
      width: 100%;
    }

    .button-group {
      display: flex;
      gap: 10px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn1 {
      color: #003366;
      padding: 5px 20px;
      background-color: white;
      border: 1px #003366 solid;
      cursor: pointer;
      border-radius: 8px;
      font-size: 16px;
      transition: all 0.2s ease-in-out;
      box-shadow: 0 10px 10px rgba(0, 0, 0, 0.1);
    }

    .btn1:hover,
    .btn1.active {
      background-color: #003366;
      color: white;
    }
    .navbar-toggler-icon{
        color: #fff !important;
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='white' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }

  </style>
</head>

<body>
  <div class="navbar-head"></div>
  <nav class="navbar navbar-expand-lg navbar-light shadow-sm px-3 py-3 mb-4">
    <!--<div class="container-fluid">-->
      <a class="navbar-brand d-flex align-items-center" href="<?= base_url() ?>">
        <img src="<?= base_url() ?>assets/pic/logo-bm.png" alt="Logo" height="50">
      </a>
      <!--<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"-->
      <!--  aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">-->
      <!--  <span class="navbar-toggler-icon"></span>-->
      <!--</button>-->
      <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
          <i class="fas fa-bars"></i>
        </button>

      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <?php if($this->session->userdata('logged_in')) : ?> 
                <?php if($this->session->userdata('status') == 'admin') : ?> 
                    <li class="nav-item"><a class="nav-link <?= $this->uri->segment(1) == 'administrator' ? 'active' : '' ?>" href="<?= base_url() ?>administrator">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= $this->uri->segment(1) == 'items' ? 'active' : '' ?>" href="<?= base_url() ?>administrator/items">Items</a></li>
                    <li class="nav-item"><a class="nav-link <?= $this->uri->segment(2) == 'register' ? 'active' : '' ?>" href="<?= base_url() ?>auth/register">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>auth/logout">Logout</a></li>
                <?php else : ?>
                    <li class="nav-item"><a class="nav-link <?= $this->uri->segment(1) == 'admin' ? 'active' : '' ?>" href="<?= base_url() ?>admin">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>auth/logout">Logout</a></li>
                <?php endif ?>
            <?php else : ?>
                    <!--<li class="nav-item"><a class="nav-link <?= $this->uri->segment(1) == '' ? 'active' : '' ?>" href="<?= base_url() ?>">Home</a></li>-->
                    <!--<li class="nav-item"><a class="nav-link <?= $this->uri->segment(1) == 'auth' ? 'active' : '' ?>" href="<?= base_url() ?>auth">Login</a></li>-->
            <?php endif ?>
        </ul>
      </div>
    <!--</div>-->
  </nav>

  <?php
  if ($isi) {
    $this->load->view($isi);
  }
  ?>
  <div class="footer">@ Copyright: Direktorat Jenderal Bina Konstruksi - Binamarga 2025</div>

</body>

</html>
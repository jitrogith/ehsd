<style>
    .activehome {
        background-color: #007BFF !important;
        color: #fff !important;
    }
</style>
<?php $uri2 = $this->uri->segment(2) ?>

<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
    aria-labelledby="userDropdown">
    <a class="dropdown-item <?= $uri2 == "" ? 'activehome':'' ?>" href="<?= base_url('') ?>">
        <i class="fas fa-home fa-sm fa-fw mr-2 text-gray-400"></i>
        Home
    </a>
    
<?php if ($this->session->userdata('status') == 'binamarga' || $this->session->userdata('status') == 'administrator') : ?>
    
    <div class="dropdown-divider"></div>

    <a class="dropdown-item mb-1 <?= $uri2 == "itemtenaga" ? 'activehome':'' ?>" href="<?= base_url('admin/itemtenaga') ?>">
        <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
        Manage Items
    </a>
    <a class="dropdown-item mb-1 <?= $uri2 == "log" ? 'activehome':'' ?>" href="<?= base_url('admin/log') ?>">
        <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
        DataLog User
    </a>
    <a class="dropdown-item mb-1 <?= $uri2 == "user" ? 'activehome':'' ?>" href="<?= base_url('admin/user') ?>">
        <i class="fas fa-users fa-sm fa-fw mr-2 text-gray-400"></i>
        Data User
    </a>
	<a class="dropdown-item mb-1 <?= $uri2 == "tahun" ? 'activehome':'' ?>" href="<?= base_url('admin/tahun') ?>">
        <i class="fas fa-users fa-sm fa-fw mr-2 text-gray-400"></i>
        Aktivasi Tahun
    </a>
    
<?php endif ?>
    
    <a class="dropdown-item mb-1 <?= $uri2 == "profile" ? 'activehome':'' ?>" href="<?= base_url('admin/profile') ?>">
        <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
        Profile
    </a>
    <div class="dropdown-divider"></div>
    <!--<a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">-->
    <a class="dropdown-item" href="<?= site_url('admin/auth/logout') ?>">
        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
        Logout
    </a>
</div>

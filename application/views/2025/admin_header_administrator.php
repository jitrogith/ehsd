<?php if ($this->session->userdata('status') == 'binamarga' || $this->session->userdata('status') == 'administrator') : ?>

<style>
    
</style>
    <!-- Divider -->
    <!--<hr class="sidebar-divider">-->
    
    <!-- Heading -->
    <div class="sidebar-heading">
        Kontrol Data
    </div>
    
    <?php $uri2 = $this->uri->segment(2) ?>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri2 == "ehsdperiode1" ? 'active':'' ?>" href="<?= base_url('2025/ehsdperiode1') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdperiode1" ? 'active':'' ?>"></i>
            <span>Periode 1</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri2 == "ehsdperiode2" ? 'active':'' ?>" href="<?= base_url('2025/ehsdperiode2') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdperiode2" ? 'active':'' ?>"></i>
            <span>Periode 2</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri2 == "ehsdperiode3" ? 'active':'' ?>" href="<?= base_url('2025/ehsdperiode3') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdperiode3" ? 'active':'' ?>"></i>
            <span>Periode 3</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri2 == "ehsdperiode4" ? 'active':'' ?>" href="<?= base_url('2025/ehsdperiode4') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdperiode4" ? 'active':'' ?>"></i>
            <span>Periode 4</span>
        </a>
    </li>
    
    <!--<hr class="sidebar-divider">-->
    
    <li class="nav-item" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri2 == "inputtenaga" ? 'active':'' ?>" href="<?= base_url('2025/inputtenaga') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri2 == "inputtenaga" ? 'active':'' ?>"></i>
            <span>Progress Input Data</span>
        </a>
    </li>
    <!--========================================-->
    
    <!--<li class="nav-item" style="font-size:13px">-->
    <!--    <a class="nav-link collapsed <?= $uri2 == "ehsdtenaga" ? 'active':'' ?>" href="<?= base_url('2025/ehsdtenaga') ?>">-->
    <!--        <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdtenaga" ? 'active':'' ?>"></i>-->
    <!--        <span>Tenaga</span>-->
    <!--    </a>-->
    <!--</li>-->
    <!--<li class="nav-item mb-n3" style="font-size:13px">-->
    <!--    <a class="nav-link collapsed <?= $uri2 == "ehsdmaterial" ? 'active':'' ?>" href="<?= base_url('2025/ehsdmaterial') ?>">-->
    <!--        <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdmaterial" ? 'active':'' ?>"></i>-->
    <!--        <span>Material</span>-->
    <!--    </a>-->
    <!--</li>-->
    <!--<li class="nav-item mb-n3" style="font-size:13px">-->
    <!--    <a class="nav-link collapsed <?= $uri2 == "ehsdalat" ? 'active':'' ?>" href="<?= base_url('2025/ehsdalat') ?>">-->
    <!--        <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdalat" ? 'active':'' ?>"></i>-->
    <!--        <span>Alat</span>-->
    <!--    </a>-->
    <!--</li>-->
    <!--<li class="nav-item mb-n3" style="font-size:13px">-->
    <!--    <a class="nav-link collapsed <?= $uri2 == "ehsditempekerjaan" ? 'active':'' ?>" href="<?= base_url('2025/ehsditempekerjaan') ?>">-->
    <!--        <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsditempekerjaan" ? 'active':'' ?>"></i>-->
    <!--        <span>Item Pekerjaan</span>-->
    <!--    </a>-->
    <!--</li>-->
    <!--<li class="nav-item mb-n3" style="font-size:13px">-->
    <!--    <a class="nav-link collapsed <?= $uri2 == "ehsdsmkk" ? 'active':'' ?>" href="<?= base_url('2025/ehsdsmkk') ?>">-->
    <!--        <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdsmkk" ? 'active':'' ?>"></i>-->
    <!--        <span>SMKK</span>-->
    <!--    </a>-->
    <!--</li>-->
    <!--<li class="nav-item" style="font-size:13px">-->
    <!--    <a class="nav-link collapsed <?= $uri2 == "ehsdpengujianteknis" ? 'active':'' ?>" href="<?= base_url('2025/ehsdpengujianteknis') ?>">-->
    <!--        <i class="fas fa-fw fa-chart-area <?= $uri2 == "ehsdpengujianteknis" ? 'active':'' ?>"></i>-->
    <!--        <span>Pengujian Teknis</span>-->
    <!--    </a>-->
    <!--</li>-->

    <!-- Divider -->
    <hr class="sidebar-divider">
    
    <!-- Heading -->
    <div class="sidebar-heading">
        Kontrol Dokumen
    </div>
    
    <?php $uri3 = $this->uri->segment(3) ?>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "dok_tenaga" ? 'active':'' ?>" href="<?= base_url('2025/admin/dok_tenaga') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "dok_tenaga" ? 'active':'' ?>"></i>
            <span>Tenaga</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "dok_material" ? 'active':'' ?>" href="<?= base_url('2025/admin/dok_material') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "dok_material" ? 'active':'' ?>"></i>
            <span>Material</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "dok_alat" ? 'active':'' ?>" href="<?= base_url('2025/admin/dok_alat') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "dok_alat" ? 'active':'' ?>"></i>
            <span>Alat</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "dok_itempekerjaan" ? 'active':'' ?>" href="<?= base_url('2025/admin/dok_itempekerjaan') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "dok_itempekerjaan" ? 'active':'' ?>"></i>
            <span>Item Pekerjaan</span>
        </a>
    </li>
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "dok_smkk" ? 'active':'' ?>" href="<?= base_url('2025/admin/dok_smkk') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "dok_smkk" ? 'active':'' ?>"></i>
            <span>SMKK</span>
        </a>
    </li>
    <li class="nav-item" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "dok_pengujianteknis" ? 'active':'' ?>" href="<?= base_url('2025/admin/dok_pengujianteknis') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "dok_pengujianteknis" ? 'active':'' ?>"></i>
            <span>Pengujian Teknis</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Kontrol Item
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item mb-n3" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "periodekontrol" ? 'active':'' ?>" href="<?= base_url('2025/admin/periodekontrol') ?>">
            <i class="fas fa-fw fa-chart-area <?= $uri3 == "periodekontrol" ? 'active':'' ?>"></i>
            <span>Periode Kontrol</span>
        </a>
    </li>
    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item" style="font-size:13px">
        <a class="nav-link collapsed <?= $uri3 == "statusinput" ? 'active':'' ?>" href="<?= base_url('2025/admin/statusinput') ?>">
            <i class="fas fa-fw fa-cog <?= $uri3 == "statusinput" ? 'active':'' ?>"></i>
            <span>Monitor Input</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider pb-3">
 

<?php endif ?>
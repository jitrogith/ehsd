<?php if ($this->session->userdata('status') == 'admin') : ?>
    <!-- Heading -->
    <div class="sidebar-heading mt-4">
        Kategori
        <?= $this->session->userdata('status') ?>
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" role="button" data-toggle="collapse" data-target="#collapsetenaga"
            aria-expanded="true" aria-controls="collapsetenaga">
            <i class="fas fa-fw fa-cog"></i>
            <span>Tenaga</span>
        </a>
        <div id="collapsetenaga" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/tenaga/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/tenaga/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/tenaga/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/tenaga/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsematerial"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Material</span>
        </a>
        <div id="collapsematerial" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/material/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/material/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/material/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/material/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsealat"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Alat</span>
        </a>
        <div id="collapsealat" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/alat/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/alat/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/alat/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/alat/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseitempekerjaan"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Item Pekerjaan</span>
        </a>
        <div id="collapseitempekerjaan" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsesmkk"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>SMKK</span>
        </a>
        <div id="collapsesmkk" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/smkk/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/smkk/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/smkk/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/smkk/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsepengujianteknis"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pengujian Teknis</span>
        </a>
        <div id="collapsepengujianteknis" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">

<?php endif ?>

<?php if ($this->session->userdata('status') == 'user') : ?>
    <!-- Heading -->
    <div class="sidebar-heading mt-4">
        Kategori
        <?= $this->session->userdata('status') ?>
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" role="button" data-toggle="collapse" data-target="#collapsetenaga"
            aria-expanded="true" aria-controls="collapsetenaga">
            <i class="fas fa-fw fa-cog"></i>
            <span>Tenaga</span>
        </a>
        <div id="collapsetenaga" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/tenaga/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/tenaga/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/tenaga/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/tenaga/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsematerial"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Material</span>
        </a>
        <div id="collapsematerial" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/material/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/material/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/material/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/material/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsealat"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Alat</span>
        </a>
        <div id="collapsealat" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/alat/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/alat/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/alat/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/alat/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseitempekerjaan"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Item Pekerjaan</span>
        </a>
        <div id="collapseitempekerjaan" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/itempekerjaan/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item mb-n4">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsesmkk"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>SMKK</span>
        </a>
        <div id="collapsesmkk" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/smkk/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/smkk/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/smkk/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/smkk/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsepengujianteknis"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pengujian Teknis</span>
        </a>
        <div id="collapsepengujianteknis" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/1') ?>">Periode 1</a>
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/2') ?>">Periode 2</a>
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/3') ?>">Periode 3</a>
                <a class="collapse-item" href="<?= base_url('2028/pengujianteknis/4') ?>">Periode 4</a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">
<?php endif ?>
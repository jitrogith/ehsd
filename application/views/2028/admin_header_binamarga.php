<?php if ($this->session->userdata('status') == 'binamarga' || $this->session->userdata('status') == 'administrator') : ?>

    <style>
        .fz10 {
            font-size: 14px !important;
            background-color: transparent !important;
            border: 0px solid transparent !important;
            color: #ccc;
        }

        .btn:hover {
            color: #fff;
        }

        .btn:active .btn:select {
            color: yellow !important;
        }
    </style>

    <div class="text-left mt-n1">
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('2028/ehsd') ?>">
                <i class="fas fa-fw fa-chart-area"></i>
                <span>eHSD Nasional</span></a>
        </li>
        <?php if ($this->uri->segment(2) == "ehsd") : ?>
            <div class="">
                <li class="nav-item mt-n4" style="font-size:13px">
                    <div class="btn fz10 filter-btn nav-link" data-kategori="Tenaga">
                        <i class="fas fa-fw fa-cog nav-item"></i>
                        <span>Tenaga</span>
                    </div>
                </li>
                <li class="nav-item mt-n4" style="font-size:13px">
                    <div class="btn fz10 filter-btn nav-link" data-kategori="Material">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Material</span>
                    </div>
                </li>
                <li class="nav-item mt-n4" style="font-size:13px">
                    <div class="btn fz10 filter-btn nav-link" data-kategori="Alat">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Alat</span>
                    </div>
                </li>
                <li class="nav-item mt-n4" style="font-size:13px">
                    <div class="btn fz10 filter-btn nav-link" data-kategori="Itempekerjaan">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Item Pekerjaan</span>
                    </div>
                </li>
                <li class="nav-item mt-n4" style="font-size:13px">
                    <div class="btn fz10 filter-btn nav-link" data-kategori="Smkk">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>SMKK</span>
                    </div>
                </li>
                <li class="nav-item mt-n4" style="font-size:13px">
                    <div class="btn fz10 filter-btn nav-link" data-kategori="Pengujianteknis">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Pengujian Teknis</span>
                    </div>
                </li>
            </div>

        <?php endif ?>
    </div>

<?php endif ?>
<?php include 'admin_header_view.php'; ?>

<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Rekap HSD per Balai</title>-->
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background: #f4f4f4;
        }
        
        .table-scroll {
            border-collapse: collapse;
            width: 100%;
        }
        .table-scroll thead {
            background: #f5f5f5;
            position: sticky;
            top: 0;
            z-index: 2;
        }
        .table-scroll th, .table-scroll td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }
        .table-scroll tbody {
            display: block;
            max-height: 500px; /* tinggi area scroll, sesuaikan */
            overflow-y: auto;
        }
        .table-scroll thead, 
        .table-scroll tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        .judul {
            text-transform: uppercase;
            font-weight: 400;
            font-size: 14px;
            /*color: red;*/
        }
        
    </style>
</head>
<body>

<?php $uri2 = $this->uri->segment(2) ?>
    
<div class="container mt-4">
    <div class="card shadow">
      <div class="card-header text-primary">
        <div class="judul"><?= $title ?></div>
        <!--<h7><b><?= $title ?></b></h7>-->
      </div>
      <div class="card-body">
            <div class="text-center mb-3">
              <a href="<?= base_url('2025/inputtenaga') ?>" class="btn btn-<?= $uri2 == "inputtenaga" ? 'primary':'secondary' ?>">Tenaga</a>
              <a href="<?= base_url('2025/inputmaterial') ?>" class="btn btn-<?= $uri2 == "inputmaterial" ? 'primary':'secondary' ?>">Material</a>
              <a href="<?= base_url('2025/inputalat') ?>" class="btn btn-<?= $uri2 == "inputalat" ? 'primary':'secondary' ?>">Alat</a>
              <a href="<?= base_url('2025/inputitempekerjaan') ?>" class="btn btn-<?= $uri2 == "inputitempekerjaan" ? 'primary':'secondary' ?>">Item Pekerjaan</a>
              <a href="<?= base_url('2025/inputsmkk') ?>" class="btn btn-<?= $uri2 == "inputsmkk" ? 'primary':'secondary' ?>">SMKK</a>
              <a href="<?= base_url('2025/inputpengujianteknis') ?>" class="btn btn-<?= $uri2 == "inputpengujianteknis" ? 'primary':'secondary' ?>">Pengujian Teknis</a>
            </div>
        <!-- Legend Klasifikasi Warna -->
        <div style="margin-bottom:15px; text-align:center;">
            <!--<strong>Persentase Input Data 2025:</strong>-->
            <div style="display:flex; justify-content:center; gap:15px; margin-top:5px;">
                <?php foreach($klasifikasi_warna as $k): ?>
                    <div style="display:flex; align-items:center; gap:5px;">
                        <div style="width:20px; height:20px; background:<?= $k['warna']; ?>; border:1px solid #999;"></div>
                        <span><?= $k['label']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        
        <!-- Tabel Data -->
        <table class="table-scroll" border="1" cellpadding="5" cellspacing="0" width="100%" style="font-size:12px">
            <thead style="background:#eee;">
                <tr>
                    <th style="width:5%">No</th>
                    <th>Balai</th>
                    <th style="width:14%">Periode 1</th>
                    <th style="width:14%">Periode 2</th>
                    <th style="width:13%">Periode 3</th>
                    <th style="width:13%">Periode 4</th>
                    <th style="width:16%">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($rekap)): ?>
                    <?php $no = 1; ?>
                    <?php foreach($rekap as $row): ?>
                        <tr>
                            <td style="width:5%"><?= $no++; ?></td>
                            <td style="text-align:left"><?= $row->balai; ?></td>
                            <td style="<?= warna_persen($row->periode1) ?>; width:14%"><?= $row->periode1; ?></td>
                            <td style="<?= warna_persen($row->periode2) ?>; width:14%"><?= $row->periode2; ?></td>
                            <td style="<?= warna_persen($row->periode3) ?>; width:13%"><?= $row->periode3; ?></td>
                            <td style="<?= warna_persen($row->periode4) ?>; width:13%"><?= $row->periode4; ?></td>
                            <td style="<?= warna_persen($row->total_periode) ?>; width:15%"><?= $row->total_periode; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" align="center">Data tidak tersedia</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
      </div>
    </div>
</div>

<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php'; ?>

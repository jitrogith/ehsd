<?php include 'admin_header_view.php';?>
<!--<!DOCTYPE html>-->
<!--<html lang="id">-->
<!--<head>-->
<!--  <meta charset="UTF-8">-->
<!--  <title>Data User</title>-->

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

  <!-- Optional Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <style>
    body, table, .btn, .dataTables_wrapper {
      font-size: 14px !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .paginate_button {
      font-size: 14px !important;
    }

    .btn-sm {
      font-size: 14px !important;
      padding: 2px 6px !important;
    }

    /* Header Tabel Biru dan Tulisan Putih */
    table.dataTable thead th {
      background-color: #007bff !important;
      color: white !important;
      vertical-align: middle;
      text-align: center;
    }
    
    table.dataTable,
    table.dataTable th,
    table.dataTable td {
      border: 1px solid #dee2e6 !important;
      border-collapse: collapse !important;
    }

  </style>
</head>
<body>
  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header text-primary">
        <h6>DataLog User</h6>
      </div>
      <div class="card-body">
        <?php if ($this->session->flashdata('message')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('message') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
          <table class="table table-bordered nowrap" id="dataTable" width="100%">
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th>Nama</th>
                        <th>Waktu</th>
                        <th style="width:10%">Keterangan</th>
                        <th>Aktivitas</th>
                        <!-- <th>IP</th> -->
                        <th>Device</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($logs as $log): ?>
                    <tr>
                        <td style="text-align:center"><?= $no++ ?></td>
                        <td><?= $log->nama ?></td>
                        <td style="text-align:center">
                            <?= date("d-m-Y H:i:s", strtotime($log->waktu)) ?>
                        </td>
                        <td><?= $log->keterangan ?></td>
                        <td><?= $log->aktivitas ?></td>
                        <!-- <td style="text-align:center"><?= $log->ip_address ?></td> -->
                        <td><?= $log->user_agent ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function () {
      $('#dataTable').DataTable({
        responsive: true,
        language: {
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          paginate: {
            previous: "<<",
            next: ">>"
          },
          zeroRecords: "Tidak ditemukan data",
        }
      });
    });
  </script>
<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php';?>
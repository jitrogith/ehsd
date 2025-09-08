<?php include 'admin_header_view.php'; ?>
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
  table,
  .btn,
  .dataTables_wrapper {
    font-size: 12px !important;
  }

  .dataTables_wrapper .dataTables_length,
  .dataTables_wrapper .dataTables_filter,
  .dataTables_wrapper .dataTables_info,
  .dataTables_wrapper .dataTables_paginate,
  .dataTables_wrapper .paginate_button {
    font-size: 12px !important;
  }

  .btn-sm {
    font-size: 12px !important;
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
        <h6>Daftar Dokumen Pengujian Teknis</h6>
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
            <thead class="bg-primary text-light py-1 fw-100">
              <tr>
                <th>Nama Balai</th>
                <th style="width:15%">Periode 1</th>
                <th style="width:15%">Periode 2</th>
                <th style="width:15%">Periode 3</th>
                <th style="width:15%">Periode 4</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dokumen as $row): ?>
                <tr>
                  <td><?= $row['balai'] ?></td>
                  <?php for ($i = 1; $i <= 4; $i++): ?>
                    <td style="text-align:center">
                      <?= !empty($row["pengujianteknis{$i}1"]) ? '<a href="' . base_url('uploads/2027/pengujianteknis/' . $row["pengujianteknis{$i}1"]) . '" target="_blank" class="btn btn-primary btn-sm mb-1">dok1</a>' : '<button class="btn btn-warning btn-sm mb-1" style="color:#000" disabled>dok1</button>' ?>
                      <?= !empty($row["pengujianteknis{$i}2"]) ? '<a href="' . base_url('uploads/2027/pengujianteknis/' . $row["pengujianteknis{$i}2"]) . '" target="_blank" class="btn btn-primary btn-sm mb-1">dok2</a>' : '<button class="btn btn-warning btn-sm mb-1" style="color:#000" disabled>dok2</button>' ?>
                    </td>
                  <?php endfor; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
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
  <?php include 'admin_footerchart_view.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
header("Content-Security-Policy: default-src 'self'; script-src 'self';");

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Optional Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
  body,
  table,
  .btn,
  .dataTables_wrapper {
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
        <h6>Pengaturan Periode Input Data eHSD</h6>
      </div>
      <div class="card-body">
        <div class="container mt-4">
          <div class="row fw-bold mb-2">
            <div class="col-md-4">Periode</div>
            <div class="col-md-4">Tanggal Mulai</div>
            <div class="col-md-4">Tanggal Selesai</div>
          </div>

          <form id="form-periode">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <div id="periode-container">
              <?php foreach ($periode as $index => $p): ?>
                <div class="row mb-2">
                  <div class="col-md-2">
                    <select name="periode[<?= $index ?>][semester]" class="form-select px-1">
                      <option value="1" <?= $p->semester == 1 ? 'selected' : '' ?>>Periode 1</option>
                      <option value="2" <?= $p->semester == 2 ? 'selected' : '' ?>>Periode 2</option>
                      <option value="3" <?= $p->semester == 3 ? 'selected' : '' ?>>Periode 3</option>
                      <option value="4" <?= $p->semester == 4 ? 'selected' : '' ?>>Periode 4</option>
                    </select>
                  </div>
                  <div class="col-md-5">
                    <input type="date" name="periode[<?= $index ?>][start]" class="form-control" value="<?= htmlspecialchars($p->start_date, ENT_QUOTES, 'UTF-8') ?>">
                  </div>
                  <div class="col-md-5">
                    <input type="date" name="periode[<?= $index ?>][end]" class="form-control" value="<?= htmlspecialchars($p->end_date, ENT_QUOTES, 'UTF-8') ?>">
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <br>
            <div class="button1">
              <!--<button type="button" class="btn btn-secondary button1" id="add-row">+ Tambah Periode</button>-->
              <button type="submit" class="btn btn-primary button1 <?= $this->session->userdata('status') !== 'administrator' ? 'disabled' : '' ?>">Simpan Periode</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    let index = <?= count($periode) ?>;

    $('#add-row').click(function() {
      $('#periode-container').append(`
            <div class="row mb-2 align-items-center">
              <div class="col-md-2">
                <select name="periode[${index}][semester]" class="form-select" required>
                  <option value="1">Semester 1</option>
                  <option value="2">Semester 2</option>
                  <option value="3">Semester 3</option>
                  <option value="4">Semester 4</option>
                </select>
              </div>
              <div class="col-md-4">
                <input type="date" name="periode[${index}][start]" class="form-control">
              </div>
              <div class="col-md-4">
                <input type="date" name="periode[${index}][end]" class="form-control">
              </div>
            
            </div>
          `);
      index++;
    });

    $('#form-periode').submit(function(e) {
      e.preventDefault();
      Swal.fire({
        title: 'Simpan Pengaturan?',
        text: "Periode yang disimpan akan menggantikan semua data sebelumnya.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: '<?= base_url("2029/administrator/simpan_periode") ?>',
            type: 'POST',
            data: $('#form-periode').serialize(),
            dataType: 'json',
            success: function(res) {
              if (res.status === 'success') {
                Swal.fire('Tersimpan!', 'Periode berhasil diperbarui.', 'success')
                  .then(() => location.reload());
              } else {
                Swal.fire('Gagal', 'Gagal menyimpan periode.', 'error');
              }
            },
            error: function() {
              Swal.fire('Error', 'Terjadi kesalahan koneksi.', 'error');
            }
          });
        }
      });
    });
  </script>

  <!--</body>-->
  <!--</html>-->
  <?php include 'admin_footerchart_view.php'; ?>
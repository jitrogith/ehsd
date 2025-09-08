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
        <h6>Monitor Status Input</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered nowrap" id="dataTable" width="100%">
                <thead>
                  <tr>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>Semester 1</th>
                    <th>Semester 2</th>
                    <th>Semester 3</th>
                    <th>Semester 4</th>
                  </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                      <tr>
                        <td><?= $user->nama ?></td>
                        <td><?= $user->email ?></td>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                          <td class="text-center">
                            <div class="form-check form-switch">
                              <input class="form-check-input toggle-edit" type="checkbox"
                                     data-id="<?= $user->id ?>"
                                     data-kolom="tenaga29_<?= $i ?>"
                                     <?= ($user->{'tenaga29_'.$i} == 1) ? 'checked' : '' ?> readonly>
                            </div>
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

    <!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
    <script>
      $('.toggle-edit').on('change', function() {
          const id = $(this).data('id');
          const kolom = $(this).data('kolom');
          const nilai = $(this).is(':checked') ? 1 : 0;
        
          $.ajax({
            url: '<?= base_url("administrator/update_kontrol") ?>',
            type: 'POST',
            data: { id: id, kolom: kolom, nilai: nilai },
            dataType: 'json',
            success: function(response) {
              if (response.status !== 'success') {
                alert('Gagal memperbarui data!');
              }
            },
            error: function() {
              alert('Terjadi kesalahan saat mengirim data.');
            }
          });
        });
    
    </script>
    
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
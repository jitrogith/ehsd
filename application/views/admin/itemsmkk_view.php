<?php include 'admin_header_view.php';?>
<!--<!DOCTYPE html>-->
<!--<html lang="id">-->
<!--<head>-->
<!--  <meta charset="UTF-8">-->
<!--  <title>Data User</title>-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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
        <h6>Item SMKK</h6>
      </div>
      <div class="card-body">
          
          <?php include 'itemmenu_view.php'; ?>
        <!-- HTML smkk -->
        <table id="itemsmkk" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width: 3%; text-align:center;">No</th>
              <th style="width: 30%;">Komponen SMKK</th>
              <th>Sub Komponen SMKK</th>
              <th style="width: 10%; text-align:center;">Kode</th>
              <th style="width: 10%; text-align:center;">Satuan</th>
              <th style="width: 15%; text-align:center;">Aksi</th>
            </tr>
          </thead>
        </table>
    
        <div class="my-3 text-end">
          <button class="btn btn-primary <?= $this->session->userdata('status') == 'binamarga'? 'disabled' : '' ?>" data-bs-toggle="modal" data-bs-target="#tambahItemModal">
            Tambah Item
          </button>
        </div>
    
        <!-- Modal Edit Item -->
        <div class="modal fade" id="editItemModal" tabindex="-1" role="dialog" aria-labelledby="editItemModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <form id="editItemForm">
              <div class="modal-content">
                <div class="modal-header bg-primary text-light">
                  <h5 class="modal-title">Edit Komponen SMKK</h5>
                  <button type="button" class="btn-close btn-light" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="original_item" id="original_item">
                  <div class="form-group mb-2">
                      <label for="edit_subkat1">Komponen SMKK</label>
                      <select id="edit_subkat1" name="subkat1" class="form-control" style="font-size:14px;" required></select>
                    </div>
                  <div class="form-group mb-2">
                    <label for="edit_item">Sub Komponen SMKK</label>
                    <input type="text" name="item" id="edit_item" class="form-control" required>
                  </div>
                  <div class="form-group mb-2">
                    <label for="edit_kode">Kode</label>
                    <input type="text" name="kode" id="edit_kode" class="form-control">
                  </div>
                  <div class="form-group mb-2">
                    <label for="edit_satuan">Satuan</label>
                    <select id="edit_satuan" name="satuan" class="form-control" style="font-size:14px;" required></select>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
              </div>
            </form>
          </div>
        </div>
    
        <!-- Modal Tambah Item -->
        <div class="modal fade" id="tambahItemModal" tabindex="-1" role="dialog" aria-labelledby="tambahItemModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <form id="tambahItemForm">
              <div class="modal-content">
                <div class="modal-header bg-primary text-light">
                  <h5 class="modal-title">Tambah Komponen SMKK</h5>
                  <button type="button" class="btn-close btn-light" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                      <label for="tambah_subkat1">Komponen SMKK</label>
                      <select id="tambah_subkat1" name="subkat1" class="form-control" style="font-size:14px;" required></select>
                    </div>
                    <div class="form-group mb-2">
                        <label for="tambah_item">Sub Komponen SMKK</label>
                        <input type="text" name="item" id="tambah_item" class="form-control" required>
                    </div>
                    <div class="form-group mb-2">
                        <label for="tambah_kode">Kode</label>
                        <input type="text" name="kode" id="tambah_kode" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label for="tambah_satuan">Satuan</label>
                        <select id="tambah_satuan" name="satuan" class="form-control" style="font-size:14px;" required></select>
                    </div>
        
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Tambah</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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

<script>
$(document).ready(function () {
  $('#itemsmkk').DataTable({
    ajax: {
      url: '<?= site_url('admin/itemsmkk/get_unique_items_ajax') ?>',
      dataSrc: 'data'
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'subkat1' },
      { data: 'items' },
      { data: 'kode', className: 'text-center' },
      { data: 'satuan', className: 'text-center' },
      { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
    ]
  });
});
</script>

<script>
    function editItem(row) {
      $('#original_item').val(row.items);
      $('#edit_item').val(row.items);
      $('#edit_kode').val(row.kode || '');
      $('#edit_satuan').val(row.satuan || '');
    
      $('#edit_subkat1').val(row.subkat1 || '').change(); // trigger agar subkat2 update
    
      var modal = new bootstrap.Modal(document.getElementById('editItemModal'));
      modal.show();
    }


  $('#editItemForm').submit(function (e) {
      e.preventDefault();
    
      const data = {
        original_item: $('#original_item').val(),
        item: $('#edit_item').val(),
        kode: $('#edit_kode').val(),
        satuan: $('#edit_satuan').val(),
        subkat1: $('#edit_subkat1').val()
      };
    
      if (!confirm('Simpan perubahan item di semua kota?')) return;
    
      $.ajax({
        url: '<?= site_url('admin/itemsmkk/update_item') ?>',
        method: 'POST',
        data: data,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            alert('✅ Perubahan berhasil disimpan');
            $('#editItemModal').modal('hide');
            $('#itemsmkk').DataTable().ajax.reload();
          } else {
            alert('❌ Gagal menyimpan perubahan');
          }
        },
        error: function () {
          alert('❌ Terjadi kesalahan saat menyimpan');
        }
      });
    });


    $('#tambahItemForm').submit(function (e) {
      e.preventDefault();
    
      const data = {
        item: $('#tambah_item').val(),
        kode: $('#tambah_kode').val(),
        satuan: $('#tambah_satuan').val(),
        subkat1: $('#tambah_subkat1').val()
      };
    
      if (!confirm('Tambah item ini untuk semua kota?')) return;
    
      $.ajax({
        url: '<?= site_url('admin/itemsmkk/tambah_item') ?>',
        method: 'POST',
        data: data,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            alert('✅ Item berhasil ditambahkan!');
            $('#tambahItemModal').modal('hide');
            $('#itemsmkk').DataTable().ajax.reload();
          } else {
            alert('❌ Gagal menambahkan item: ' + (res.message || ''));
          }
        },
        error: function () {
          alert('❌ Terjadi kesalahan saat menambahkan item.');
        }
      });
    });

</script>

<script>
  function hapusItem(namaItem) {
    if (confirm("Apakah Anda yakin ingin menghapus item '" + namaItem + "' dari semua kota?")) {
      $.ajax({
        url: '<?= site_url("admin/itemsmkk/delete_item_by_name") ?>',
        type: 'POST',
        data: { item: namaItem },
        success: function(response) {
          alert('✅ Item berhasil dihapus!');
          $('#itemsmkk').DataTable().ajax.reload(); // reload data
        },
        error: function(xhr, status, error) {
          alert('❌ Gagal menghapus item.');
        }
      });
    }
  }
  
    let subkategoriData = {};

    function loadSubkategoriDropdowns() {
        $.getJSON('<?= site_url('admin/itemsmkk/get_subkategori_dropdown') ?>', function (data) {
          populateDropdown('#edit_subkat1', data);
          populateDropdown('#tambah_subkat1', data);
        });
    }
    
    function loadSatuanDropdowns() {
        $.getJSON('<?= site_url('admin/itemsmkk/get_satuan_dropdown') ?>', function (data) {
          populateDropdown('#edit_satuan', data);
          populateDropdown('#tambah_satuan', data);
        });
    }
    
    function populateDropdown(selector, options) {
      const select = $(selector);
      select.empty();
      select.append('<option value="">-- Pilih --</option>');
      options.forEach(opt => {
        select.append(`<option value="${opt}">${opt}</option>`);
      });
    }
    
    $(document).ready(function () {
      loadSubkategoriDropdowns();
      loadSatuanDropdowns();
    
    });
    
</script>
<!--</body>-->
<!--</html>-->

<?php include 'admin_footerchart_view.php';?>
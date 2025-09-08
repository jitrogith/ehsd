<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>eHSD Nasional - Binamarga</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css"/>
  <style>
    .container-fluid { padding: 30px 50px 100px; }
    .filter-btn { margin: 5px; }
    table.dataTable td { white-space: nowrap; vertical-align: top; }
  </style>
</head>
<body>
<div class="container-fluid mt-4">
  <div class="text-center mb-3">
    <button class="btn btn-primary filter-btn active" data-kategori="Tenaga">Tenaga</button>
    <button class="btn btn-secondary filter-btn" data-kategori="Material">Material</button>
    <button class="btn btn-secondary filter-btn" data-kategori="Alat">Alat</button>
    <button class="btn btn-secondary filter-btn" data-kategori="Itempekerjaan">Item Pekerjaan</button>
    <button class="btn btn-secondary filter-btn" data-kategori="SMKK">SMKK</button>
    <button class="btn btn-secondary filter-btn" data-kategori="PengujianTeknis">Pengujian Teknis</button>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label>Balai:</label>
      <select id="balaiSelect" class="form-select">
        <option value="">-- Pilih Balai --</option>
        <?php foreach ($balai as $b): ?>
          <option value="<?= $b->balai ?>"><?= $b->balai ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Provinsi:</label>
      <select id="provinsiSelect" class="form-select">
        <option value="">-- Semua Provinsi --</option>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <button id="exportBtn" class="btn btn-outline-primary">Export ke Excel</button>
    </div>
    <div class="col-md-6 text-end">
      <button id="saveBtn" class="btn btn-success">Simpan</button>
    </div>
  </div>

  <div class="table-responsive">
    <table id="hsdTable" class="table table-striped display nowrap" style="width:100%">
      <thead><tr></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script>
let currentKategori = 'Tenaga';
let dataTable;

function loadData(kategori, provinsi = '') {
  let url = "<?= site_url('hsd/get_by_kategori/') ?>" + kategori;
  if (provinsi) url += '/' + encodeURIComponent(provinsi);
  $.getJSON(url, res => renderTable(res.columns, res.data));
}

function renderTable(columns, data) {
  if ($.fn.DataTable.isDataTable('#hsdTable')) dataTable.destroy();
  $('#hsdTable thead tr').empty(); $('#hsdTable tbody').empty();

  columns.forEach(col => $('#hsdTable thead tr').append(`<th>${mapHeader(col)}</th>`));
  data.forEach(row => {
    const tr = $('<tr></tr>');
    columns.forEach(col => {
      let v = row[col] ?? row[col.toLowerCase()] ?? '';
      if (!isNaN(v) && typeof v === 'number' && col !== 'Kode' && col !== 'Satuan')
        v = parseFloat(v).toLocaleString('id-ID',{minimumFractionDigits:2});
      tr.append(`<td>${v}</td>`);
    });
    $('#hsdTable tbody').append(tr);
  });

  dataTable = $('#hsdTable').DataTable({
    scrollX: true,
    dom: 'Bfrtip',
    buttons: ['excelHtml5'],
    pageLength: 20,
    responsive: true,
  });
}

function mapHeader(col) {
  const k = currentKategori.toLowerCase(), c = col.toLowerCase();
  const m = {
    tenaga: { subkat1: 'Tenaga', subkat2: 'Tenaga', item: 'Tenaga' },
    material: { subkat1: 'Material', subkat2: 'Material', item: 'Material' },
    alat: { subkat1: 'Alat', subkat2: 'Alat', item: 'Alat' },
    itempekerjaan: { subkat1: 'Item Pekerjaan', subkat2: 'Item Pekerjaan', item: 'Item Pekerjaan' },
    smkk: { subkat1: 'Komponen SMKK', subkat2: 'SubKomponenSMKK', item: 'Sub Komponen SMKK' },
    pengujianteknis: { subkat1: 'Bidang Pengujian', subkat2: 'Jenis Pengujian', item: 'Parameter Pengujian' }
  };
  return m[k]?.[c] || col;
}

// On DOM ready
$(function() {
  // Set default Balai & load data
  const defaultBalai = "BBPJN DKI Jakarta dan Jawa Barat";
  $('#balaiSelect').val(defaultBalai).trigger('change');
  currentKategori = 'Tenaga';

  $('.filter-btn').click(function() {
    $('.filter-btn').removeClass('btn-primary active').addClass('btn-secondary');
    $(this).removeClass('btn-secondary').addClass('btn-primary active');
    currentKategori = $(this).data('kategori');
    $('#provinsiSelect').val('');
    loadData(currentKategori);
  });

  $('#balaiSelect').change(function() {
    const b = $(this).val();
    $('#provinsiSelect').html('<option value="">-- Semua Provinsi --</option>');
    if (!b) return loadData(currentKategori);

    $.getJSON("<?= site_url('hsd/get_provinsi_dropdown/') ?>" + encodeURIComponent(b), opts => {
      opts.forEach(o => $('#provinsiSelect').append(`<option value="${o.provinsi}">${o.provinsi}</option>`));
      loadData(currentKategori);
    });
  });

  $('#provinsiSelect').change(function() {
    loadData(currentKategori, $(this).val());
  });

  $('#exportBtn').click(() => dataTable.button('.buttons-excel').trigger());
  $('#saveBtn').click(() => alert('Tombol Simpan aktifkan sesuai kebutuhan backend.'));
});
</script>
</body>
</html>

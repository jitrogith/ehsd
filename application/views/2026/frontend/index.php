<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Harga HSD per Kota (Editable)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable@14.0.0/dist/handsontable.full.min.css">
  <style>
    .filter-btn { margin: 5px; }
    #hsdTable { overflow-x: auto; }
  </style>
</head>

<body>
  <div class="container-fluid mt-4">
    <h4 class="mb-3 text-center">Daftar Harga HSD per Kota (Editable)</h4>

    <div class="row mb-3">
      <div class="col-md-4">
        <select id="balaiSelect" class="form-select">
          <option value="">Semua Balai</option>
          <?php foreach ($balai as $b): ?>
            <option value="<?= $b->balai ?>"><?= $b->balai ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <select id="provinsiSelect" class="form-select">
          <option value="">Semua Provinsi</option>
          <?php foreach ($provinsi as $p): ?>
            <option value="<?= $p->provinsi ?>"><?= $p->provinsi ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <button id="saveBtn" class="btn btn-success float-end">Simpan</button>
      </div>
    </div>

    <div class="text-center mb-3">
      <button class="btn btn-primary filter-btn active" data-kategori="Makanan">Makanan</button>
      <button class="btn btn-secondary filter-btn" data-kategori="Transportasi">Transportasi</button>
      <button class="btn btn-secondary filter-btn" data-kategori="Pendidikan">Pendidikan</button>
    </div>

    <div id="hsdTable" class="handsontable"></div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/handsontable@14.0.0/dist/handsontable.full.min.js"></script>

  <script>
    let hot;
    let currentKategori = "Makanan";
    let columnsDef = [];
    let currentData = [];

    function renderHandsontable(columns, data) {
      const container = document.getElementById('hsdTable');
      if (hot) hot.destroy();

      columnsDef = columns.map(col => ({
        data: col,
        readOnly: col.toLowerCase() === 'item',
        type: col.toLowerCase() === 'item' ? 'text' : 'numeric',
        numericFormat: col.toLowerCase() !== 'item' ? { pattern: '0,0.00', culture: 'id-ID' } : undefined
      }));

      hot = new Handsontable(container, {
        data: data,
        colHeaders: columns,
        columns: columnsDef,
        stretchH: 'all',
        height: 'auto',
        licenseKey: 'non-commercial-and-evaluation',
        rowHeaders: true,
        manualColumnResize: true,
        contextMenu: true,
        className: 'htRight',
        columnSorting: true
      });
    }

    function loadData(kategori) {
      const provinsi = $('#provinsiSelect').val();
      const url = "<?= site_url('hsd/get_by_kategori/') ?>" + kategori + (provinsi ? '/' + encodeURIComponent(provinsi) : '');

      $.getJSON(url, function(res) {
        currentData = res;
        renderHandsontable(res.columns, res.data.map(row => {
          let obj = {};
          res.columns.forEach(col => {
            obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
          });
          return obj;
        }));
      });
    }

    function renderByBalai(balai, kategori) {
      $.getJSON("<?= site_url('hsd/get_provinsi_dropdown/') ?>" + encodeURIComponent(balai), function(data) {
        $('#provinsiSelect').html('<option value="">Semua Provinsi</option>');
        data.forEach(function(p) {
          $('#provinsiSelect').append('<option value="' + p.provinsi + '">' + p.provinsi + '</option>');
        });

        const allProv = data.map(d => d.provinsi);
        const url = "<?= site_url('hsd/get_by_kategori/') ?>" + kategori + '/' + encodeURIComponent(allProv.join(','));
        $.getJSON(url, function(res) {
          currentData = res;
          renderHandsontable(res.columns, res.data.map(row => {
            let obj = {};
            res.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
            });
            return obj;
          }));
        });
      });
    }

    $(document).ready(function() {
      loadData(currentKategori);

      $('.filter-btn').click(function() {
        $('.filter-btn').removeClass("btn-primary active").addClass("btn-secondary");
        $(this).removeClass("btn-secondary").addClass("btn-primary active");
        currentKategori = $(this).data('kategori');
        const balai = $('#balaiSelect').val();
        if (balai) {
          renderByBalai(balai, currentKategori);
        } else {
          loadData(currentKategori);
        }
      });

      $('#provinsiSelect').change(function() {
        const provinsi = $(this).val();
        const url = "<?= site_url('hsd/get_by_kategori/') ?>" + currentKategori;
        $.getJSON(url + (provinsi ? '/' + encodeURIComponent(provinsi) : ''), function(res) {
          currentData = res;
          renderHandsontable(res.columns, res.data.map(row => {
            let obj = {};
            res.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
            });
            return obj;
          }));
        });
      });

      $('#balaiSelect').change(function() {
        const balai = $(this).val();
        if (balai) {
          renderByBalai(balai, currentKategori);
        } else {
          $('#provinsiSelect').html('<option value="">Semua Provinsi</option>');
          loadData(currentKategori);
        }
      });

      $('#saveBtn').click(function() {
        const editedData = hot.getData();
        const headers = currentData.columns;

        const payload = editedData.map(row => {
          let obj = {};
          headers.forEach((col, i) => {
            obj[col] = row[i];
          });
          return obj;
        });

        $.ajax({
          url: "<?= site_url('hsd/save_data') ?>",
          method: 'POST',
          contentType: 'application/json',
          data: JSON.stringify({
            kategori: currentKategori,
            data: payload
          }),
          success: function(response) {
            alert('✅ Data berhasil disimpan!');
          },
          error: function() {
            alert('❌ Gagal menyimpan data.');
          }
        });
      });
    });
  </script>
</body>

</html>
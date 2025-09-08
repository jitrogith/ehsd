<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Chart Harga Item per Periode</title>-->
<!--    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>-->
<!--    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!--    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />-->
<!--    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>-->

<!--</head>-->
<!--<body>-->
<!--  <h4>Perkembangan Harga Item</h4>-->

<!--<label style="font-size:12px">Kota:</label>-->
<select id="kota" class="select2" style="width:100%; font-size:12px">
  <option value="">-- Pilih Kota --</option>
  <?php foreach ($kota as $row): ?>
    <option value="<?= $row->kota ?>" <?= ($row->kota == 'Kota Adm Jakarta Pusat') ? 'selected' : '' ?>>
      <?= $row->kota ?>
    </option>
  <?php endforeach; ?>
</select>

<!-- Dropdown Kategori -->
<!--<label style="font-size:12px">Kategori:</label>-->
<select id="kategori" class="select2" style="width:100%;">
  <option value="tenaga" selected>Tenaga</option>
  <option value="material">Material</option>
  <option value="alat">Alat</option>
  <option value="itempekerjaan">Item Pekerjaan</option>
  <option value="smkk">SMKK</option>
  <option value="pengujianteknis">Pengujian Teknis</option>
</select>

<!--<label style="font-size:12px">Item:</label>-->
<select id="item" class="select2" style="width:100%;">
  <option value="">-- Pilih Item --</option>
  <?php foreach ($items_progress as $row): ?>
    <option value="<?= $row->items ?>" <?= ($row->items == 'Pekerja') ? 'selected' : '' ?>>
      <?= $row->items ?>
    </option>
  <?php endforeach; ?>
</select>

<canvas id="hargaChart" width="600" height="300"></canvas>

<script>
  let ctx_progress = document.getElementById('hargaChart').getContext('2d');
  let chart_progress;

  // Inisialisasi saat halaman dimuat
  $(document).ready(function() {
    $('.select2').select2({
      placeholder: 'Cari...',
      allowClear: true
    });

    // Load awal dengan default yang benar
    const defaultKategori = 'tenaga';
    const defaultKota = 'Kota Adm Jakarta Pusat';
    const defaultItem = 'Pekerja';

    $('#kategori').val(defaultKategori).trigger('change');
    loadDropdowns(defaultKategori, defaultKota, defaultItem);
  });

  function updateChart(kategori, kota, item) {
    $.ajax({
      url: "<?= base_url('2026/chartprogress/get_chart_data') ?>",
      type: "POST",
      data: {
        kategori: kategori,
        kota: kota,
        item: item
      },
      dataType: "json",
      success: function(response) {
        if (chart_progress) chart_progress.destroy();
        chart_progress = new Chart(ctx_progress, {
          type: 'line',
          data: {
            labels: response.periode,
            datasets: [{
              label: 'Harga',
              data: response.harga,
              borderColor: 'blue',
              backgroundColor: 'rgba(0,0,255,0.1)',
              fill: true,
              tension: 0.3
            }]
          }
        });
      }
    });
  }

  function loadDropdowns(kategori, defaultKota = '', defaultItem = '') {
    $.ajax({
      url: '<?= base_url('2026/chartprogress/get_dropdown_options') ?>',
      method: 'POST',
      data: {
        kategori: kategori
      },
      dataType: 'json',
      success: function(res) {
        $('#kota').empty().append('<option value="">-- Pilih Kota --</option>');
        $('#item').empty().append('<option value="">-- Pilih Item --</option>');

        $.each(res.kota, function(i, kota) {
          const selected = kota === defaultKota ? 'selected' : '';
          $('#kota').append('<option value="' + kota + '" ' + selected + '>' + kota + '</option>');
        });

        $.each(res.item, function(i, item) {
          const selected = item === defaultItem ? 'selected' : '';
          $('#item').append('<option value="' + item + '" ' + selected + '>' + item + '</option>');
        });

        $('#kota').val(defaultKota).trigger('change');
        $('#item').val(defaultItem).trigger('change');

        if (kategori && defaultKota && defaultItem) {
          updateChart(kategori, defaultKota, defaultItem);
        }
      }
    });
  }

  // Saat dropdown berubah
  $('#kategori').on('change', function() {
    let kategori = $(this).val();
    loadDropdowns(kategori);
  });

  // Trigger update chart jika user ganti pilihan
  $('#kota, #item').on('change', function() {
    const kategori = $('#kategori').val();
    const kota = $('#kota').val();
    const item = $('#item').val();
    if (kategori && kota && item) {
      updateChart(kategori, kota, item);
    }
  });
</script>

<!--</body>-->
<!--</html>-->
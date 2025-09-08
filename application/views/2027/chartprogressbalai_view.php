<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Chart Progress Harga</title>-->
<!--    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>-->
<!--    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<style>
    select {
        font-size: 12px;
        margin: 5px 10px 10px 0;
    }

    table {
        font-size: 12px;
        margin-top: 20px;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 5px 10px;
        text-align: center;
    }
</style>
<!--</head>-->
<!--<body>-->

<!--    <h3>Progress Harga Item</h3>-->

<!-- Dropdown Filter -->
<!--<label>Provinsi:</label>-->
<select id="provinsi_progress" class="select2 col-12 mb-n2"></select>

<!--<label>Kota:</label>-->
<select id="kota_progress" class="select2 col-12 mb-n2" style="width:100%; font-size:12px"></select>

<!--<label>Kategori:</label>-->
<select id="kategori_progress" class="select2 col-12 mb-n2" style="width:100%; font-size:12px">
    <option value="tenaga">Tenaga</option>
    <option value="material">Material</option>
    <option value="alat">Alat</option>
    <option value="itempekerjaan">Item Pekerjaan</option>
    <option value="smkk">SMKK</option>
    <option value="pengujianteknis">Pengujian Teknis</option>
</select>

<!--<label>Item:</label>-->
<select id="item_progress" class="select2 col-12" style="width:100%; font-size:12px"></select>

<canvas id="progressChart" width="400" height="200"></canvas>

<table id="hargaTable" style="width:100%; font-size:12px">
    <thead>
        <tr id="periodeRow">
            <th>Periode</th>
        </tr>
    </thead>
    <tbody>
        <tr id="hargaRow">
            <th>Harga (Rp)</th>
        </tr>
    </tbody>
</table>

<script>
    $(document).ready(function() {
        function loadProvinsi() {
            $.getJSON('<?= site_url('2027/Chartprogressbalai/get_provinsi') ?>', function(data) {
                $('#provinsi_progress').empty();
                data.forEach(p => {
                    $('#provinsi_progress').append(`<option value="${p.provinsi}">${p.provinsi}</option>`);
                });
                loadKota(); // auto load kota setelah provinsi tersedia
            });
        }

        function loadKota() {
            const provinsi = $('#provinsi_progress').val();
            const kategori = $('#kategori_progress').val();
            $.post('<?= site_url('2027/Chartprogressbalai/get_kota_by_provinsi') ?>', {
                provinsi,
                kategori
            }, function(data) {
                const res = JSON.parse(data);
                $('#kota_progress').empty();
                res.forEach(k => {
                    $('#kota_progress').append(`<option value="${k.kota}">${k.kota}</option>`);
                });
                loadItems();
            });
        }

        function loadItems() {
            const kategori = $('#kategori_progress').val();
            $.post('<?= site_url('2027/Chartprogressbalai/get_dropdown_options') ?>', {
                kategori
            }, function(data) {
                const res = JSON.parse(data);
                $('#item_progress').empty();
                res.item.forEach(i => {
                    $('#item_progress').append(`<option value="${i}">${i}</option>`);
                });
                updateChartAndTable();
            });
        }

        function updateChartAndTable() {
            const kategori = $('#kategori_progress').val();
            const kota = $('#kota_progress').val();
            const item = $('#item_progress').val();

            if (!kategori || !kota || !item) return;

            $.post('<?= site_url('2027/Chartprogressbalai/get_chart_data') ?>', {
                kategori,
                kota,
                item
            }, function(data) {
                const res = JSON.parse(data);

                // Chart
                myChart.data.labels = res.periode;
                myChart.data.datasets[0].data = res.harga;
                myChart.update();

                // Tabel Horizontal
                const periodeRow = $('#periodeRow');
                const hargaRow = $('#hargaRow');
                periodeRow.find('th:gt(0)').remove();
                hargaRow.find('th:gt(0)').remove();
                res.periode.forEach((p, i) => {
                    periodeRow.append(`<th>${p}</th>`);
                    hargaRow.append(`<th>${res.harga[i].toLocaleString()}</th>`);
                });
                $('#hargaTable').show();
            });
        }

        $('#provinsi_progress').change(loadKota);
        $('#kategori_progress').change(() => {
            loadKota();
        });
        $('#kota_progress, #item_progress').change(updateChartAndTable);

        // Inisialisasi Chart
        const ctx = document.getElementById('progressChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Harga per Periode',
                    data: [],
                    borderColor: '#fd007e',
                    backgroundColor: 'rgba(255, 192, 203, 0.5)',
                    fill: true,
                    tension: 0.2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Awal: Load Provinsi
        loadProvinsi();
    });
</script>

<!--</body>-->
<!--</html>-->
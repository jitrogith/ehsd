<?php
header("X-Frame-Options: SAMEORIGIN"); // Anti-Clickjacking
header("X-Content-Type-Options: nosniff"); // MIME sniffing protection
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload"); // HSTS (aktif hanya jika sudah pakai HTTPS)
header("Content-Security-Policy: frame-ancestors 'self';"); // Alternatif anti-clickjacking via CSP
// if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
//     ini_set('zlib.output_compression', 'Off');
//     header("Content-Encoding: identity");
// }
// header("X-Pad: " . str_repeat("0", rand(1, 50)));
?>
<?php include 'admin_header_view.php'; ?>
<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<title>Chart Harga per Kota</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- DataTables Buttons -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<style>
    select,
    label {
        font-size: 14px;
        margin: 5px;
    }

    canvas#hargaChartKota {
        max-width: 1100px;
    }

    table {
        font-size: 12px;
        border-collapse: collapse;
        margin-top: 20px;
    }

    td,
    th {
        border: 1px solid #ccc;
        padding: 4px 6px;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        padding: 5px 12px;
        margin-top: 10px;
    }
</style>
<div class="row">
    <div class="col-md-6">
        <div>
            <!--<label>Pilih Provinsi:</label>-->
            <select id="provinsiSelect" class="select2" style="width:100%; font-size:12px">
                <option value="">Semua Provinsi</option>
            </select>
        </div>
        <div>
            <!--<label>Pilih Tabel:</label>-->
            <select id="tabelSelect" class="select2" style="width:100%; font-size:12px">
                <option value="tenaga">Tenaga</option>
                <option value="material">Material</option>
                <option value="alat">Alat</option>
                <option value="itempekerjaan">Item Pekerjaan</option>
                <option value="smkk">SMKK</option>
                <option value="pengujianteknis">Pengujian Teknis</option>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div>
            <!--<label>Pilih Item:</label>-->
            <select id="itemSelect" class="select2" style="width:100%; font-size:12px"></select>
        </div>
        <div class="select2" style="width:100%; font-size:12px">
            <label><input type="checkbox" id="showHarga" checked> Periode-1</label>
            <label><input type="checkbox" id="showHarga2" checked> Periode-2</label>
            <label><input type="checkbox" id="showHarga3" checked> Periode-3</label>
            <label><input type="checkbox" id="showHarga4" checked> Periode-4</label>
        </div>
    </div>
</div>

<canvas id="hargaChartKota" height="150"></canvas>

<hr>
<h4>Data Harga per Kota (Tabel)</h4>
<table id="tabelHarga" class="display" style="width:100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Kota</th>
            <th>Harga</th>
            <th>Harga2</th>
            <th>Harga3</th>
            <th>Harga4</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<script>
    let chart;

    function updateChart(data) {
        const ctx = document.getElementById('hargaChartKota').getContext('2d');
        const kotaLabels = data.kota;
        const datasets = [];

        const warna = {
            harga: 'rgba(255, 99, 132, 0.8)', // merah
            harga2: 'rgba(54, 162, 235, 0.8)', // biru
            harga3: 'rgba(75, 192, 192, 0.8)', // hijau
            harga4: 'rgba(153, 102, 255, 0.8)' // ungu
        };

        if ($('#showHarga').is(':checked')) {
            datasets.push({
                label: 'Periode-1',
                data: data.harga,
                backgroundColor: warna.harga
            });
            datasets.push({
                label: 'Avg Periode-1',
                data: Array(kotaLabels.length).fill(data.avg.harga),
                type: 'line',
                borderColor: warna.harga,
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0
            });
        }

        if ($('#showHarga2').is(':checked')) {
            datasets.push({
                label: 'Periode-2',
                data: data.harga2,
                backgroundColor: warna.harga2
            });
            datasets.push({
                label: 'Avg Periode-2',
                data: Array(kotaLabels.length).fill(data.avg.harga2),
                type: 'line',
                borderColor: warna.harga2,
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0
            });
        }

        if ($('#showHarga3').is(':checked')) {
            datasets.push({
                label: 'Periode-3',
                data: data.harga3,
                backgroundColor: warna.harga3
            });
            datasets.push({
                label: 'Avg Periode-3',
                data: Array(kotaLabels.length).fill(data.avg.harga3),
                type: 'line',
                borderColor: warna.harga3,
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0
            });
        }

        if ($('#showHarga4').is(':checked')) {
            datasets.push({
                label: 'Periode-4',
                data: data.harga4,
                backgroundColor: warna.harga4
            });
            datasets.push({
                label: 'Avg Periode-4',
                data: Array(kotaLabels.length).fill(data.avg.harga4),
                type: 'line',
                borderColor: warna.harga4,
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0
            });
        }

        if (chart) chart.destroy();
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: kotaLabels,
                datasets: datasets
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },

            }
        });

    }

    let dataTable;

    function initTable() {
        dataTable = $('#tabelHarga').DataTable({
            data: [], // mulai kosong
            columns: [{
                    title: 'No'
                },
                {
                    title: 'Kota'
                },
                {
                    title: 'Harga'
                },
                {
                    title: 'Harga2'
                },
                {
                    title: 'Harga3'
                },
                {
                    title: 'Harga4'
                }
            ],
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
            info: true,
            dom: 'Bfrtip',
            buttons: [{
                extend: 'excelHtml5',
                title: 'Data Harga per Kota',
                text: 'Download Excel',
                className: 'btn btn-sm btn-success'
            }],
            initComplete: function() {
                // apply initial visibility sesuai checkbox
                toggleTableColumns();
            }
        });

        // ketika checkbox di-toggle, cukup hide/show kolom
        $('#showHarga').on('change', () => toggleTableColumns());
        $('#showHarga2').on('change', () => toggleTableColumns());
        $('#showHarga3').on('change', () => toggleTableColumns());
        $('#showHarga4').on('change', () => toggleTableColumns());
    }

    function updateTable(data) {
        // siapkan array untuk DataTable: setiap row jadi array [No, Kota, h1, h2, h3, h4]
        const rows = data.kota.map((k, i) => [
            i + 1,
            k,
            data.harga[i],
            data.harga2[i],
            data.harga3[i],
            data.harga4[i]
        ]);

        // bersihkan & tambahkan data baru
        dataTable.clear();
        dataTable.rows.add(rows);
        dataTable.draw();
    }

    function toggleTableColumns() {
        const table = $('#tabelHarga').DataTable();
        table.column(2).visible($('#showHarga').is(':checked'));
        table.column(3).visible($('#showHarga2').is(':checked'));
        table.column(4).visible($('#showHarga3').is(':checked'));
        table.column(5).visible($('#showHarga4').is(':checked'));
    }

    function loadItems() {
        const tabel = $('#tabelSelect').val();
        $.getJSON('<?= site_url("2025/Chartharga/get_items_by_table") ?>/' + tabel, function(data) {
            $('#itemSelect').empty();
            data.forEach(function(item) {
                $('#itemSelect').append('<option value="' + item + '">' + item + '</option>');
            });
            loadData();
        });
    }

    function loadProvinsi() {
        $.getJSON('<?= site_url("2025/Chartharga/get_all_provinsi") ?>', function(data) {
            data.forEach(function(prov) {
                $('#provinsiSelect').append('<option value="' + prov + '">' + prov + '</option>');
            });
        });
    }

    function loadData() {
        const tabel = $('#tabelSelect').val();
        const item = $('#itemSelect').val();
        const provinsi = $('#provinsiSelect').val();

        $.post('<?= site_url("2025/Chartharga/get_chart_data_harga") ?>', {
            tabel,
            item,
            provinsi
        }, function(data) {
            updateChart(data);
            updateTable(data);
            toggleTableColumns();
        }, 'json');
    }

    $('#showHarga, #showHarga2, #showHarga3, #showHarga4').change(function() {
        loadData();
    });

    $(function() {
        initTable();
        loadProvinsi();
        loadItems();

        $('#tabelSelect').change(loadItems);
        $('#itemSelect, #provinsiSelect').change(loadData);
        $('#showHarga, #showHarga2, #showHarga3, #showHarga4').change(loadData);
    });
</script>
<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php'; ?>
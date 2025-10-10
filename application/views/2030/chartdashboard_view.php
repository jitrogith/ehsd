<?php include 'admin_header_view.php'; ?>
<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<title>Chart Harga per Kota</title>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
<link href='https://fonts.googleapis.com/css?family=Lato' rel='stylesheet'>


<style>
    body {
        font-family: 'Lato';
    }

    select,
    label {
        font-size: 14px;
        margin: 5px;
    }

    canvas#hargaChartKota {
        max-width: 900px;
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

    .select.select2 {
        font-size: 12px !important;
    }

    .select2-container--default .select2-selection--single {
        font-size: 12px !important;
        height: 26px;
    }

    .select2-results__option {
        font-size: 12px !important;
    }

    /*label {*/
    /*  font-size: 14px !important;*/
    /*} */

    table,
    .btn,
    .dataTables_wrapper {
        font-size: 12px !important;
        color: #000 !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .paginate_button {
        font-size: 12px !important;
    }

    .btn-sm {
        font-size: 14px !important;
        padding: 2px 6px !important;
    }

    #loginModal {
        display: none;
        position: fixed;
        z-index: 1040+;
        padding-top: 100px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .logintext {
        color: white !important;
    }

    .modal-content {
        margin: auto;
        background: #fff;
        width: 300px;
    }

    .dt-button.btn-primary {
        background-color: #0d6efd !important;
        /* Bootstrap Primary */
        border-color: #0d6efd !important;
        color: white !important;
    }
</style>

<style>
    @keyframes bounceArrow {
        0% {
            transform: translateY(-50%) translateX(0);
        }

        50% {
            transform: translateY(-50%) translateX(-5px);
        }

        100% {
            transform: translateY(-50%) translateX(0);
        }
    }
</style>

<div class="container-fluid mb-5">
    <!--<div class="d-grid gap-2 d-md-flex justify-content-md-end">-->
    <!--    <button id="screenshotBtn" class="btn btn-sm btn-light shadow-sm mb-2 mt-n2" style="border:1px solid #000"><i class="fa fa-camera text-danger"></i></button>-->
    <!--</div>-->
    <div style="position: fixed; top: 80px; right: 10px; z-index: 99;">
        <button id="screenshotBtn" class="btn btn-sm btn-light shadow-sm"
            style="border:1px solid #000; position: relative;">
            <i class="fa fa-camera text-danger"></i>
            <!-- Panah -->
            <!--<span style="-->
            <!--    position: absolute;-->
            <!--    top: 50%;-->
            <!--    left: -25px;-->
            <!--    transform: translateY(-50%);-->
            <!--    color: red;-->
            <!--    font-size: 20px;-->
            <!--    animation: bounceArrow 1s infinite;-->
            <!--">➤</span>-->
        </button>
    </div>
    <div class="row">
        <!-- Jumlah Balai Card Example -->
        <div class="col-xl-2 col-6 mb-4" style="font-size:14px">
            <div class="card border-left-primary shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ml-0">
                            <div class="text-primary text-uppercase mb-1">Balai</div>
                            <div class="h5 mb-0 text-gray-800"><?= $jumlah_balai ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Provinsi Card Example -->
        <div class="col-xl-2 col-6 mb-4" style="font-size:14px">
            <div class="card border-left-success shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ml-0">
                            <div class="text-primary text-uppercase mb-1">Provinsi</div>
                            <div class="h5 mb-0 text-gray-800"><?= $jumlah_provinsi ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kota/Kabupaten Card Example -->
        <div class="col-xl-2 col-6 mb-4" style="font-size:14px">
            <div class="card border-left-info shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ml-0">
                            <div class="text-primary text-uppercase mb-1">Kota/Kab</div>
                            <div class="h5 mb-0 mr-3 text-gray-800"><?= $jumlah_kota ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kategori Card Example -->
        <div class="col-xl-2 col-6 mb-4" style="font-size:14px">
            <div class="card border-left-primary shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ml-0">
                            <div class="text-primary text-uppercase mb-1">Kategori</div>
                            <div class="h5 mb-0 text-gray-800">6</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-6 mb-4" style="font-size:14px">
            <div class="card border-left-success shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ml-0">
                            <div class="text-primary text-uppercase mb-1">Admin Balai</div>
                            <div class="h5 mb-0 text-gray-800"><?= $jumlah_balai ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-6 mb-4" style="font-size:14px">
            <div class="card border-left-info shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ml-0">
                            <div class="text-primary text-uppercase mb-1">User Balai</div>
                            <div class="h5 mb-0 text-gray-800"><?= $jumlah_user_biasa ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card shadow p-0">
                    <div class="card-header bg-primary text-light">
                        <div style="font-size:14px">Harga per Kota</div>
                    </div>
                    <div class="row m-3">
                        <div class="col-md-6 m-0">
                            <!-- Tambahkan dropdown balai di sini -->
                            <div>
                                <select id="balaiSelect" class="select2" style="width:100%; font-size:12px">
                                    <?php foreach ($balai_list as $b): ?>
                                        <option value="<?= $b['balai'] ?>">
                                            <?= $b['balai'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Dropdown provinsi -->
                            <div>
                                <select id="provinsiSelect" class="select2" style="width:100%; font-size:12px">
                                    <?php foreach ($default_provinsi as $p): ?>
                                        <option value="<?= $p ?>">
                                            <?= $p ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Dropdown tabel -->
                            <div>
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
                        <div class="col-md-6 m-0">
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

                    <!--<div id="avgDisplay" class="text-center mb-2" style="font-size:14px; font-weight:bold"></div>-->

                    <div class="mx-4 text-center col-md-12">
                        <canvas id="hargaChartKota" height="100"></canvas>
                    </div>

                    <div class="mx-2 p-2">
                        <table id="tabelHarga" class="display" style="width:100%">
                            <thead class="text-light" style="background-color:#176EEE">
                                <tr>
                                    <th style="width:5%">No</th>
                                    <th style="text-align:center">Kota</th>
                                    <th style="text-align:center">Periode-1</th>
                                    <th style="text-align:center">Periode-2</th>
                                    <th style="text-align:center">Periode-3</th>
                                    <th style="text-align:center">Periode-4</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card shadow">
                    <div
                        class="card-header bg-primary text-light">
                        <div style="font-size:14px">Harga Max,Min,& Rata-rata</div>
                    </div>
                    <div class="p-2">
                        <?php if ($this->session->userdata('status') == 'admin' || $this->session->userdata('status') == 'user') : ?>
                            <?php include 'chartminmaxbalai_view.php'; ?>
                        <?php endif ?>
                        <?php if ($this->session->userdata('status') == 'administrator' || $this->session->userdata('status') == 'binamarga') : ?>
                            <?php include 'chartminmaxall_view.php'; ?>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card shadow">
                    <div
                        class="card-header bg-primary text-light">
                        <div style="font-size:14px">Perkembangan Harga</div>
                    </div>
                    <div class="p-2">
                        <?php include 'chartprogressbalai_view.php'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Login -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="<?= site_url('admin/auth/login') ?>" method="post">
                <div class="modal-header bg-primary text-light">
                    <h5 class="modal-title">Login eHSD</h5>
                </div>
                <div class="modal-body">
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" required autofocus>
                    </div>
                    <div class="form-group mt-3">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-block logintext">LOGIN</button>
                </div>
            </form>
        </div>
    </div>
</div>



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

        let html = '';
        if ($('#showHarga').is(':checked')) html += `Periode-1 Avg: ${data.avg.harga}<br>`;
        if ($('#showHarga2').is(':checked')) html += `Periode-2 Avg: ${data.avg.harga2}<br>`;
        if ($('#showHarga3').is(':checked')) html += `Periode-3 Avg: ${data.avg.harga3}<br>`;
        if ($('#showHarga4').is(':checked')) html += `Periode-4 Avg: ${data.avg.harga4}<br>`;
        $('#avgDisplay').html(html);

    }

    let dataTable;

    function initTable() {
        dataTable = $('#tabelHarga').DataTable({
            data: [],
            columns: [{
                    title: 'No'
                },
                {
                    title: 'Kota'
                },
                {
                    title: 'Periode-1'
                },
                {
                    title: 'Periode-2'
                },
                {
                    title: 'Periode-3'
                },
                {
                    title: 'Periode-4'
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
                title: 'Data Harga per KotaKab',
                text: 'Download Tabel',
                className: 'btn btn-sm btn-primary',
            }],
            initComplete: function() {
                toggleTableColumns();
            },

            // 🖍️ Tambahkan di sini:
            createdRow: function(row, data, dataIndex) {
                // Jangan warnai baris terakhir (baris rata-rata)
                if (data[1]?.includes('Rata-rata')) return;

                const avg = window.currentAverages || {}; // kita simpan avg global
                const cellsToCheck = [2, 3, 4, 5]; // indeks kolom harga

                cellsToCheck.forEach((colIdx, i) => {
                    const cell = $('td', row).eq(colIdx);
                    const cellValue = parseFloat(data[colIdx].replace(/,/g, '')); // hapus koma, lalu parse
                    const avgKey = ['harga', 'harga2', 'harga3', 'harga4'][i];
                    const avgValue = parseFloat(avg[avgKey]);

                    if (!isNaN(cellValue) && !isNaN(avgValue)) {
                        if (cellValue > avgValue) {
                            cell.css('background-color', '#f8d7da'); // merah muda (danger)
                            cell.css('color', '#000'); // teks hitam
                        } else if (cellValue < avgValue) {
                            cell.css('background-color', '#fff3cd'); // kuning muda (warning)
                            cell.css('color', '#000'); // teks hitam
                        }
                    }
                });
            }
        });

        // toggle kolom
        $('#showHarga').on('change', () => toggleTableColumns());
        $('#showHarga2').on('change', () => toggleTableColumns());
        $('#showHarga3').on('change', () => toggleTableColumns());
        $('#showHarga4').on('change', () => toggleTableColumns());
    }


    function updateTable(data) {
        window.currentAverages = data.avg;

        const rows = data.kota.map((k, i) => [
            i + 1,
            k,
            data.harga[i] != null ? data.harga[i].toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : '',
            data.harga2[i] != null ? data.harga2[i].toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : '',
            data.harga3[i] != null ? data.harga3[i].toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : '',
            data.harga4[i] != null ? data.harga4[i].toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : ''
        ]);

        // Baris rata-rata dengan warna teks hitam
        const avgRow = [
            '', // No kosong
            '<strong style="color:#000">Rata-rata</strong>',
            data.avg.harga ? parseFloat(data.avg.harga).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : '',
            data.avg.harga2 ? parseFloat(data.avg.harga2).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : '',
            data.avg.harga3 ? parseFloat(data.avg.harga3).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : '',
            data.avg.harga4 ? parseFloat(data.avg.harga4).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : ''
        ];

        rows.push(avgRow);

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

    function loadItems(callback) {
        const tabel = $('#tabelSelect').val();
        $.getJSON('<?= site_url("2030/Chartharga/get_items_by_table") ?>/' + tabel, function(data) {
            $('#itemSelect').empty();
            data.forEach(function(item) {
                $('#itemSelect').append('<option value="' + item + '">' + item + '</option>');
            });
            if (callback) callback();
        }).fail(function(jqXHR, textStatus, errorThrown) {
            console.error("Error loading items:", textStatus, errorThrown);
            if (callback) callback();
        });
    }

    // chartdashboardyes_view.php
    function loadProvinsi() {
        // Kosongkan dulu
        $('#provinsiSelect').empty().append('<option value="">Semua Provinsi</option>');

        const balai = $('#balaiSelect').val();

        if (balai) {
            // Encode URI untuk handle spasi/karakter khusus
            const encodedBalai = encodeURIComponent(balai);

            $.getJSON('<?= site_url("2030/Chartharga/get_provinsi_by_balai") ?>/' + encodedBalai, function(data) {
                if (data && data.length > 0) {
                    data.forEach(function(prov) {
                        $('#provinsiSelect').append('<option value="' + prov + '">' + prov + '</option>');
                    });
                } else {
                    console.log("Tidak ada data provinsi untuk balai ini");
                }
            }).fail(function(jqXHR, textStatus, errorThrown) {
                console.error("Error load provinsi:", textStatus, errorThrown);
            });
        } else {
            // Load semua provinsi jika tidak ada balai dipilih
            $.getJSON('<?= site_url("2030/Chartharga/get_all_provinsi") ?>', function(data) {
                data.forEach(function(prov) {
                    $('#provinsiSelect').append('<option value="' + prov + '">' + prov + '</option>');
                });
            });
        }
    }

    function loadData() {
        const tabel = $('#tabelSelect').val();
        const item = $('#itemSelect').val();
        const provinsi = $('#provinsiSelect').val();

        // Tampilkan loading indicator
        const chartContainer = $('#hargaChartKota').closest('.text-center');
        chartContainer.append('<div class="spinner-border text-primary" id="chartLoading"></div>');

        $.post('<?= site_url("2030/Chartharga/get_chart_data_harga") ?>', {
            tabel,
            item,
            provinsi
        }, function(data) {
            updateChart(data);
            updateTable(data);
            toggleTableColumns();

            // Hapus loading indicator
            $('#chartLoading').remove();
        }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
            console.error("Error loading chart data:", textStatus, errorThrown);
            $('#chartLoading').remove();
        });
    }

    $(function() {
        // Inisialisasi DataTable
        initTable();

        // Event handler
        $('#balaiSelect').change(function() {
            loadProvinsi();
            loadData();
        });

        // Load items dan kemudian load data
        loadItems(function() {
            // Setelah items selesai di-load, baru load data
            loadData();
        });

        // Event handler lainnya
        $('#tabelSelect').change(function() {
            loadItems(function() {
                loadData();
            });
        });

        $('#itemSelect, #provinsiSelect').change(loadData);
        $('#showHarga, #showHarga2, #showHarga3, #showHarga4').change(loadData);
    });
</script>

<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>-->

<script>
    $(document).ready(function() {
        <?php if (!$this->session->userdata('logged_in')): ?>
            $('#loginModal').modal('show');
        <?php endif; ?>
    });
</script>


<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php'; ?>
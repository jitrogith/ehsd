<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Chart Harga Item per Periode</title>-->
<!--    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>-->
<!--    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<style>
    select {
        font-size: 12px;
        margin-right: 10px;
    }

    canvas #hargaChartMinMax {
        max-width: 700px;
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
</style>
<!--</head>-->
<!--<body>-->

<!--<h4>Statistik Harga Itemtes</h4>-->

<!--<label class="mb-n3" style="font-size:12px">Provinsi:</label>-->
<select id="provinsiall" class="select2 col-12 mb-n2" style="width:100%; font-size:12px">
    <option value="">Semua Provinsi</option>
    <?php foreach ($provinsi as $p): ?>
        <option value="<?= $p->provinsi ?>"><?= $p->provinsi ?></option>
    <?php endforeach; ?>
</select>
<br>
<!--<label>Kategori:</label>-->
<select id="kategoriall" class="select2 col-12 mb-n2" style="width:100%; font-size:12px">
    <?php foreach ($kategori as $k): ?>
        <option value="<?= $k ?>" <?= $k == $default_kategori ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
    <?php endforeach; ?>
</select>

<!--<label>Item:</label>-->
<select id="itemall" class="select2 col-12" style="width:100%; font-size:12px"></select>

<canvas id="hargaChartMinMax"></canvas>

<div id="tableContainer" style="width:100%; font-size:12px"></div>

<script>
    $(document).ready(function() {
        $('#provinsiall').select2({
            placeholder: "Semua Provinsi", // Placeholder utama (jika option kosong ada)
            language: {
                searching: function() {
                    return "Sedang mencari..."; // Ganti "Cari..."
                },
                noResults: function() {
                    return "Tidak ditemukan";
                }
            },
            minimumResultsForSearch: 0 // Selalu tampilkan kotak pencarian meskipun sedikit
        });
    });
</script>

<script>
    $(document).ready(function() {
        function loadItems(kategori) {
            $.post("<?= site_url('2030/Chartminmaxall/get_items') ?>", {
                kategori: kategori
            }, function(res) {
                let data = JSON.parse(res);
                let html = '';
                for (let item of data) {
                    html += `<option value="${item.items}" ${item.items === "Pekerja" ? 'selected' : ''}>${item.items}</option>`;
                }
                $('#itemall').html(html).trigger('change');
            });
        }

        function loadProvinsi(kategori) {
            $.post("<?= site_url('2030/Chartminmaxall/get_provinsi') ?>", {
                kategori: kategori
            }, function(res) {
                let data = JSON.parse(res);
                let html = '<option value="">Semua Provinsi</option>';
                for (let p of data) {
                    html += `<option value="${p.provinsi}">${p.provinsi}</option>`;
                }
                $('#provinsiall').html(html);
            });
        }

        function updateChart() {
            let kategori = $('#kategoriall').val();
            let item = $('#itemall').val();
            let provinsi = $('#provinsiall').val();
            $.post("<?= site_url('2030/Chartminmaxall/get_chart_data') ?>", {
                kategori,
                item,
                provinsi
            }, function(res) {
                let data = JSON.parse(res);
                let ctx = document.getElementById('hargaChartMinMax').getContext('2d');
                if (window.barChart) window.barChart.destroy();
                window.barChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Periode 1', 'Periode 2', 'Periode 3', 'Periode 4'],
                        datasets: [{
                                label: 'Harga Terendah',
                                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                                data: [
                                    data.minmax.periode1.min,
                                    data.minmax.periode2.min,
                                    data.minmax.periode3.min,
                                    data.minmax.periode4.min
                                ]
                            },
                            {
                                label: 'Harga Tertinggi',
                                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                                data: [
                                    data.minmax.periode1.max,
                                    data.minmax.periode2.max,
                                    data.minmax.periode3.max,
                                    data.minmax.periode4.max
                                ]
                            },
                            {
                                label: 'Harga Rata-rata',
                                backgroundColor: 'rgba(255, 206, 86, 0.6)',
                                data: [
                                    data.average.periode1,
                                    data.average.periode2,
                                    data.average.periode3,
                                    data.average.periode4
                                ]
                            }
                        ]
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

                let html = `
                <table>
                    <tr>
                        <th>Periode</th><th>Harga Terendah</th><th>Kota Min</th><th>Harga Tertinggi</th><th>Kota Maks</th><th>Harga Rata-rata</th>
                    </tr>`;
                for (let i = 1; i <= 4; i++) {
                    let p = 'periode' + i;
                    html += `<tr>
                    <td>${i}</td>
                    <td>${data.minmax[p].min}</td>
                    <td>${data.minmax[p].min_kota}</td>
                    <td>${data.minmax[p].max}</td>
                    <td>${data.minmax[p].max_kota}</td>
                    <td>${data.average[p].toFixed(2)}</td>
                </tr>`;
                }
                html += `</table>`;
                $('#tableContainer').html(html);
            });
        }

        $('#kategoriall').on('change', function() {
            let kat = $(this).val();
            loadItems(kat);
            loadProvinsi(kat);
        });

        $('#itemall, #provinsiall').on('change', function() {
            updateChart();
        });

        // initial load
        loadItems('<?= $default_kategori ?>');
        updateChart();
    });
</script>

<!--</body>-->
<!--</html>-->
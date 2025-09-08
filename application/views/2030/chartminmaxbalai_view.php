<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Chart Harga Per Periode</title>-->
<!--    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>-->
<!--    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<style>
    select {
        font-size: 12px;
        margin-right: 10px;
    }

    table,
    th,
    td {
        border: 1px solid #ccc;
        border-collapse: collapse;
        font-size: 12px;
    }

    canvas {
        max-width: 700px;
    }

    th,
    td {
        padding: 5px;
        text-align: center;
    }
</style>
<!--</head>-->
<!--<body>-->

<!--<h3>Statistik Harga Satuan per Periode</h3>-->

<select id="balai" class="select2 col-12 mb-n2" style="width:100%; font-size:12px">
    <?php foreach ($balai as $b): ?>
        <option value="<?= $b->balai ?>"><?= $b->balai ?></option>
    <?php endforeach; ?>
</select>

<select id="provinsi" class="select2 col-12 mb-n2" style="width:100%; font-size:12px"></select>
<!--<br>-->
<select id="kategoribalai" class="select2 col-12 mb-n2" style="width:100%; font-size:12px">
    <?php foreach ($kategori as $kat): ?>
        <option value="<?= $kat ?>" <?= $kat == $default_kategori ? 'selected' : '' ?>><?= ucfirst($kat) ?></option>
    <?php endforeach; ?>
</select>

<select id="itembalai" class="select2 col-12" style="width:100%; font-size:12px"></select>

<canvas id="myChart"></canvas>

<br>
<table id="tableHarga" style="width:100%; font-size:12px">
    <thead>
        <tr>
            <th>Periode</th>
            <th>Harga Minimum</th>
            <th>Kota Min</th>
            <th>Harga Maksimum</th>
            <th>Kota Maks</th>
            <th>Harga Rata-rata</th>
        </tr>
    </thead>
    <tbody id="tableBody"></tbody>

</table>

<script>
    $(document).ready(function() {
        loadProvinsi();
        loadItems();

        $('#balai').change(function() {
            loadProvinsi();
            loadChart();
        });

        $('#kategoribalai').change(function() {
            loadItems();
            loadChart();
        });

        $('#provinsi, #itembalai').change(function() {
            loadChart();
        });

        function loadProvinsi() {
            var balai = $('#balai').val();
            $.post('<?= base_url("2030/chartminmaxbalai/get_provinsi_by_balai") ?>', {
                balai: balai
            }, function(data) {
                var provs = JSON.parse(data);
                $('#provinsi').html('');
                $.each(provs, function(i, val) {
                    $('#provinsi').append('<option value="' + val.provinsi + '">' + val.provinsi + '</option>');
                });
                loadChart(); // trigger loadChart setelah provinsi terisi
            });
        }

        function loadItems() {
            var kategori = $('#kategoribalai').val();
            $.post('<?= base_url("2030/chartminmaxbalai/get_items_by_kategori") ?>', {
                kategori: kategori
            }, function(data) {
                var items = JSON.parse(data);
                $('#itembalai').html('');
                $.each(items, function(i, val) {
                    $('#itembalai').append('<option value="' + val.items + '">' + val.items + '</option>');
                });
                loadChart(); // trigger loadChart setelah item terisi
            });
        }

        let chartInstance = null;

        function loadChart() {
            const kategori = $('#kategoribalai').val();
            const item = $('#itembalai').val();
            const provinsi = $('#provinsi').val();
            const balai = $('#balai').val();

            if (!item || !provinsi || !kategori) return;

            renderChart(kategori, balai, provinsi, item);
            renderTable(kategori, balai, provinsi, item);
        }

        function renderChart(kategori, balai, provinsi, item) {
            $.ajax({
                url: '<?= base_url("2030/chartminmaxbalai/get_chart_data") ?>',
                method: 'POST',
                data: {
                    kategori,
                    balai,
                    provinsi,
                    item
                },
                dataType: 'json',
                success: function(data) {
                    if (chartInstance) chartInstance.destroy();

                    const labels = ['Periode 1', 'Periode 2', 'Periode 3', 'Periode 4'];

                    chartInstance = new Chart(document.getElementById('myChart'), {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                    label: 'Harga Terendah',
                                    data: data.min,
                                    backgroundColor: 'rgba(54, 162, 235, 0.7)'
                                },
                                {
                                    label: 'Harga Tertinggi',
                                    data: data.max,
                                    backgroundColor: 'rgba(255, 99, 132, 0.7)'
                                },
                                {
                                    label: 'Harga Rata-rata',
                                    data: data.avg,
                                    backgroundColor: 'rgba(255, 206, 86, 0.6)'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top'
                                },
                                title: {
                                    display: true,
                                    text: 'Harga per Periode'
                                }
                            }
                        }
                    });
                }
            });
        }

        function renderTable(kategori, balai, provinsi, item) {
            $.ajax({
                url: '<?= base_url("2030/chartminmaxbalai/get_table_data") ?>',
                method: 'POST',
                data: {
                    kategori,
                    balai,
                    provinsi,
                    item
                },
                dataType: 'json',
                success: function(data) {
                    $('#tableBody').empty();

                    const periods = ['1', '2', '3', '4'];
                    for (let i = 0; i < 4; i++) {
                        $('#tableBody').append(`
                        <tr>
                            <td>${periods[i]}</td>
                            <td>${data.min[i]}</td>
                            <td>${data.kota_min[i]}</td>
                            <td>${data.max[i]}</td>
                            <td>${data.kota_max[i]}</td>
                            <td>${data.avg[i]}</td>
                        </tr>
                    `);
                    }
                }
            });
        }

    });
</script>
<!--</body>-->
<!--</html>-->
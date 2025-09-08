<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--<title>Statistik Harga Item</title>-->
<!--<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>-->
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<style>
    #data-table {
        font-size: 12px;
        display: none;
    }

    #toggle-table {
        margin-bottom: 10px;
    }
</style>
<!--</head>-->
<!--<body>-->
<!--    <h3 id="judul-chart">Statistik Harga: <?= $selected_item ?></h3>-->

<!--<label style="font-size:12px">Kategori:</label>-->
<select id="kategori-select" class="select2 col-12" style="width:100%; font-size:12px">
    <?php foreach ($kategori as $kat): ?>
        <option value="<?= $kat ?>" <?= ($kat == $selected_kategori) ? 'selected' : '' ?>>
            <?= ucfirst($kat) ?>
        </option>
    <?php endforeach; ?>
</select>

<!--<label style="font-size:12px">Item:</label>-->
<select class="select2" id="item-select" style="width:100%; font-size:12px"></select>

<canvas id="myChart" height="150"></canvas>
<br>
<button id="toggle-table" class="btn btn-primary btn-sm" style="font-size:12px">Show Table</button>

<table id="data-table" class="table table-sm table-bordered">
    <thead class="text-dark text-center" style="background-color:#FBDB93">
        <tr>
            <th style="vertical-align:middle">Periode</th>
            <th style="vertical-align:middle">Harga Min</th>
            <th style="vertical-align:middle">Kota Min</th>
            <th style="vertical-align:middle">Harga<br>Rata-rata</th>
            <th style="vertical-align:middle">Harga Max</th>
            <th style="vertical-align:middle">Kota Max</th>
        </tr>
    </thead>
    <tbody class="text-dark shadow"></tbody>
</table>

<script>
    let chart;
    $(document).ready(function() {
        const selectedKategori = $('#kategori-select').val();
        const defaultItem = 'Pekerja';

        function loadItems(kategori, selected = '') {
            $.post('<?= base_url("2026/chartminmax/get_items") ?>', {
                kategori
            }, function(data) {
                let items = JSON.parse(data);
                let options = '';
                items.forEach((item, index) => {
                    let selectedAttr = (item.items === selected || (!selected && item.items === 'Pekerja')) ? 'selected' : '';
                    options += `<option value="${item.items}" ${selectedAttr}>${item.items}</option>`;
                });
                $('#item-select').html(options).trigger('change');
            });
        }

        function updateChart(kategori, item) {
            $.post('<?= base_url("2026/chartminmax/get_chart_data") ?>', {
                kategori,
                item
            }, function(data) {
                let res = JSON.parse(data);
                let labels = ['Periode 1', 'Periode 2', 'Periode 3', 'Periode 4'];
                let mins = [],
                    maxs = [],
                    avgs = [];
                let tableBody = '';

                [1, 2, 3, 4].forEach(i => {
                    let periode = res['periode' + i];
                    let hargas = periode.map(x => parseFloat(x.harga));
                    let kotas = periode.map(x => x.kota);

                    let minVal = Math.min(...hargas);
                    let maxVal = Math.max(...hargas);
                    let avgVal = hargas.reduce((a, b) => a + b, 0) / hargas.length;

                    let minKota = periode.find(x => parseFloat(x.harga) === minVal)?.kota || '';
                    let maxKota = periode.find(x => parseFloat(x.harga) === maxVal)?.kota || '';

                    mins.push(minVal);
                    maxs.push(maxVal);
                    avgs.push(avgVal.toFixed(2));

                    tableBody += `
                    <tr>
                        <td class="text-center">${i}</td>
                        <td style="text-align:right">${minVal.toLocaleString('en-EN')}</td>
                        <td>${minKota}</td>
                        <td style="text-align:right">${avgVal.toFixed(2)}</td>
                        <td style="text-align:right">${maxVal.toLocaleString('en-EN')}</td>
                        <td>${maxKota}</td>
                    </tr>`;
                });

                $('#data-table tbody').html(tableBody);

                if (chart) chart.destroy();
                chart = new Chart(document.getElementById('myChart'), {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                                label: 'Min',
                                data: mins,
                                backgroundColor: 'rgba(255,99,132,0.6)'
                            },
                            {
                                label: 'Rata-rata',
                                data: avgs,
                                backgroundColor: 'rgba(54,162,235,0.6)'
                            },
                            {
                                label: 'Max',
                                data: maxs,
                                backgroundColor: 'rgba(75,192,192,0.6)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });

                $('#judul-chart').text(`Statistik Harga: ${item}`);
            });
        }

        // Load default
        loadItems(selectedKategori, defaultItem);

        // When kategori changed
        $('#kategori-select').change(function() {
            let kategori = $(this).val();
            loadItems(kategori);
        });

        // When item changed
        $('#item-select').change(function() {
            let kategori = $('#kategori-select').val();
            let item = $(this).val();
            updateChart(kategori, item);
        });

        // Toggle table visibility
        $('#toggle-table').click(function() {
            $('#data-table').toggle();
            $(this).text($('#data-table').is(':visible') ? 'Hide Table' : 'Show Table');
        });
    });
</script>
<!--</body>-->
<!--</html>-->
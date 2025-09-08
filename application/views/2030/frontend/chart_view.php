<!DOCTYPE html>
<html>
<head>
    <title>Chart Distribusi Harga</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Distribusi Harga Rata-rata per Kota</h2>
    <p>Provinsi: <strong><?= $provinsi ?></strong></p>
    <p>Kategori: <strong><?= $kategori ?></strong></p>

    <canvas id="chartKota" width="800" height="400"></canvas>

    <script>
        const ctx = document.getElementById('chartKota').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($chart_data, 'kota')) ?>,
                datasets: [{
                    label: 'Harga Rata-rata',
                    data: <?= json_encode(array_map('intval', array_column($chart_data, 'rata_harga'))) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>

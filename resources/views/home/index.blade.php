<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
<div class="container mt-2">
<nav class="navbar navbar-expand navbar-dark bg-dark" aria-label="Second navbar example">
<div class="container-fluid">
<a class="navbar-brand" href="#">.: SIMA :.</a>
<div class="collapse navbar-collapse" id="navbarsExample02">
<ul class="navbar-nav me-auto">
<li class="nav-item">
<a class="nav-link" href="{{ route('home.index') }}">Home</a>
</li>
<li class="nav-item">
<a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a>
</li>
<li class="nav-item">
<a class="nav-link" aria-current="page" href="{{ route('pribadi.index') }}">Data
Pribadi</a>
</li>
<li class="nav-item">
<a class="nav-link active" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
</li>
</ul>
</div>
</div>
</nav>


    <!-- TITLE -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2>Data Mahasiswa Universitas Semarang</h2>
            </div>
        </div>
    </div>

    <!-- CHART -->
    <div class="container mt-5" style="max-width: 80%;">
        <canvas id="barChart"></canvas>
    </div>

    <!-- CHART SCRIPT -->
    <script>
        const ctx = document.getElementById('barChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($data['labels']),
                datasets: [{
                    label: 'Jenis Data',
                    data: @json($data['data']),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>
</html>

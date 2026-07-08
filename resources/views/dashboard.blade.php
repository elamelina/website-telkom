<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Monitoring Perangkat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ECECEC;
            font-family: 'Segoe UI', sans-serif;
        }

        /* HEADER */
        .navbar-custom {
            background: #E30613;
            height: 80px;
        }

        .logo-title {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .nav-link {
            color: white !important;
            font-size: 18px;
            margin-left: 35px;
            text-decoration: none;
        }

        .active-menu {
            border-bottom: 4px solid white;
            padding-bottom: 8px;
        }

        /* CARD */
        .chart-card {
            background: white;
            border-radius: 25px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .chart-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* CHART */
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid px-4">
            <span class="logo-title">
                Monitoring Perangkat Pelanggan
            </span>

            <div class="ms-auto d-flex align-items-center">
                <a href="{{ route('dashboard') }}" class="nav-link active-menu">
                    Dashboard
                </a>
                <a href="{{ route('data-perangkat') }}" class="nav-link">
                    Data Perangkat
                </a>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 pb-5">
        <div class="chart-card">
            <h4 class="chart-title">
                Grafik Berdasarkan Status Perangkat
            </h4>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h4 class="chart-title">
                Grafik Berdasarkan Jenis Perangkat
            </h4>
            <div class="chart-container">
                <canvas id="jenisChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        /* STATUS CHART (Dinamis dari Database) */
        new Chart(document.getElementById('statusChart'), {
            type: 'bar',
            data: {
                labels: ['OK', 'NO OK'],
                datasets: [{
                    data: [{{ $statusOk }}, {{ $statusNoOk }}],
                    backgroundColor: [
                        '#58D26A',
                        '#E05252'
                    ],
                    borderRadius: 10,
                    barThickness: 100
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#ccc'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        /* JENIS CHART (Otomatis Mengikuti Kolom Database Secara Dinamis) */
        new Chart(document.getElementById('jenisChart'), {
            type: 'bar',
            data: {
                // Merubah array PHP dari DB menjadi array Javascript JSON murni
                labels: {!! json_encode($jenisLabels) !!},
                datasets: [{
                    data: {!! json_encode($jenisTotals) !!},
                    backgroundColor: '#5D9AE4',
                    borderRadius: 10,
                    barThickness: 100
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#ccc'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
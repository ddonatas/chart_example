<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charts Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .wrapper {
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
            gap: 20px;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: 250px;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .sidebar h2 {
            color: #333;
            margin-bottom: 25px;
            font-size: 1.3em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        .nav-list {
            list-style: none;
        }

        .nav-item {
            margin-bottom: 10px;
        }

        .nav-link {
            display: block;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .nav-link:hover {
            background-color: #f0f0f0;
            border-left-color: #667eea;
            padding-left: 20px;
        }

        .nav-link.active {
            background-color: #667eea;
            color: white;
            border-left-color: #764ba2;
        }

        .divider {
            height: 1px;
            background: #e0e0e0;
            margin: 15px 0;
        }

        /* Main Content */
        .main-content {
            flex: 1;
        }

        .header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
        }

        .header h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 1.1em;
        }

        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 20px;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        }

        .chart-title {
            font-size: 1.3em;
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-bottom: 15px;
        }

        .chart-info {
            background: #f5f5f5;
            padding: 12px;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            font-size: 0.95em;
            color: #555;
        }

        .single-chart {
            grid-column: 1 / -1;
        }

        .single-chart .chart-container {
            height: 400px;
        }

        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                top: 0;
                width: 100%;
            }

            .charts-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: flex;
                gap: 10px;
                overflow-x: auto;
                padding: 15px;
            }

            .sidebar h2 {
                display: none;
            }

            .nav-list {
                display: flex;
                gap: 10px;
            }

            .nav-item {
                margin-bottom: 0;
                flex-shrink: 0;
            }

            .nav-link {
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <h2>📊 Charts</h2>
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="{{ route('charts.dashboard') }}" class="nav-link {{ !isset($activeChart) ? 'active' : '' }}">
                        All Charts
                    </a>
                </li>
                <div class="divider"></div>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'pie') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'pie' ? 'active' : '' }}">
                        Pie Chart
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'bar') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'bar' ? 'active' : '' }}">
                        Bar Chart
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'line') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'line' ? 'active' : '' }}">
                        Line Chart
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'doughnut') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'doughnut' ? 'active' : '' }}">
                        Doughnut Chart
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'scatter') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'scatter' ? 'active' : '' }}">
                        Scatter Chart
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'radar') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'radar' ? 'active' : '' }}">
                        Radar Chart
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('charts.type', 'bubble') }}" class="nav-link {{ isset($activeChart) && $activeChart === 'bubble' ? 'active' : '' }}">
                        Bubble Chart
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1>📊 Charts Dashboard</h1>
                <p>Interactive Data Visualization with Chart.js</p>
            </div>

            <div class="charts-container">
                <!-- Pie Chart -->
                <div class="chart-card">
                    <h2 class="chart-title">Pie Chart</h2>
                    <div class="chart-container">
                        <canvas id="pieChart"></canvas>
                    </div>
                    <div class="chart-info">
                        Product distribution across categories
                    </div>
                </div>

                <!-- Bar Chart -->
                <div class="chart-card">
                    <h2 class="chart-title">Bar Chart</h2>
                    <div class="chart-container">
                        <canvas id="barChart"></canvas>
                    </div>
                    <div class="chart-info">
                        Monthly sales comparison
                    </div>
                </div>

                <!-- Line Chart -->
                <div class="chart-card">
                    <h2 class="chart-title">Line Chart</h2>
                    <div class="chart-container">
                        <canvas id="lineChart"></canvas>
                    </div>
                    <div class="chart-info">
                        Weekly growth trends
                    </div>
                </div>

                <!-- Doughnut Chart -->
                <div class="chart-card">
                    <h2 class="chart-title">Doughnut Chart</h2>
                    <div class="chart-container">
                        <canvas id="doughnutChart"></canvas>
                    </div>
                    <div class="chart-info">
                        Group distribution overview
                    </div>
                </div>

                <!-- Scatter Chart -->
                <div class="chart-card">
                    <h2 class="chart-title">Scatter Chart</h2>
                    <div class="chart-container">
                        <canvas id="scatterChart"></canvas>
                    </div>
                    <div class="chart-info">
                        X-Y relationship visualization
                    </div>
                </div>

                <!-- Radar Chart -->
                <div class="chart-card">
                    <h2 class="chart-title">Radar Chart</h2>
                    <div class="chart-container">
                        <canvas id="radarChart"></canvas>
                    </div>
                    <div class="chart-info">
                        Multi-dimensional parameters
                    </div>
                </div>

                <!-- Bubble Chart -->
                <div class="chart-card single-chart">
                    <h2 class="chart-title">Bubble Chart</h2>
                    <div class="chart-container">
                        <canvas id="bubbleChart"></canvas>
                    </div>
                    <div class="chart-info">
                        Three-dimensional data visualization with variable bubble size
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Pie Chart
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: [
                    @foreach($pieData as $item)
                        '{{ $item->name }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($pieData as $item)
                            {{ $item->y }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Bar Chart
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: [
                    @foreach($barData as $item)
                        '{{ $item->name }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Sales',
                    data: [
                        @foreach($barData as $item)
                            {{ $item->y }},
                        @endforeach
                    ],
                    backgroundColor: '#667eea',
                    borderColor: '#5568d3',
                    borderWidth: 2,
                    borderRadius: 5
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
                            color: 'rgba(0,0,0,0.05)'
                        }
                    }
                }
            }
        });

        // Line Chart
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: [
                    @foreach($lineData as $item)
                        '{{ $item->name }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Growth',
                    data: [
                        @foreach($lineData as $item)
                            {{ $item->y }},
                        @endforeach
                    ],
                    borderColor: '#764ba2',
                    backgroundColor: 'rgba(118, 75, 162, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#764ba2',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    }
                }
            }
        });

        // Doughnut Chart
        const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    @foreach($doughnutData as $item)
                        '{{ $item->name }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($doughnutData as $item)
                            {{ $item->y }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#FF9999',
                        '#66B2FF',
                        '#99FF99'
                    ],
                    borderColor: '#fff',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Scatter Chart
        const scatterCtx = document.getElementById('scatterChart').getContext('2d');
        new Chart(scatterCtx, {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Data Points',
                    data: [
                        @foreach($scatterData as $item)
                            { x: {{ $item->x }}, y: {{ $item->y }} },
                        @endforeach
                    ],
                    backgroundColor: '#FF6384',
                    borderColor: '#FF6384',
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    x: {
                        type: 'linear',
                        position: 'bottom',
                        title: {
                            display: true,
                            text: 'X Value'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Y Value'
                        }
                    }
                }
            }
        });

        // Radar Chart
        const radarCtx = document.getElementById('radarChart').getContext('2d');
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: [
                    @foreach($radarData as $item)
                        '{{ $item->name }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Parameters',
                    data: [
                        @foreach($radarData as $item)
                            {{ $item->y }},
                        @endforeach
                    ],
                    borderColor: '#36A2EB',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    pointBackgroundColor: '#36A2EB',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        // Bubble Chart
        const bubbleCtx = document.getElementById('bubbleChart').getContext('2d');
        new Chart(bubbleCtx, {
            type: 'bubble',
            data: {
                datasets: [{
                    label: 'Data Bubbles',
                    data: [
                        @foreach($bubbleData as $item)
                            { x: {{ $item->x }}, y: {{ $item->y }}, r: {{ ($item->x + $item->y) / 4 }} },
                        @endforeach
                    ],
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: '#FF6384',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    x: {
                        type: 'linear',
                        position: 'bottom',
                        title: {
                            display: true,
                            text: 'X Axis'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Y Axis'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>

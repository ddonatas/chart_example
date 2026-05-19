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

        .container {
            max-width: 1200px;
            margin: 0 auto;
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

        .menu {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .menu h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .menu-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            list-style: none;
        }

        .menu-link {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid #ddd;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .menu-link:hover {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        .charts-grid {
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

        footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            padding-top: 20px;
        }

        @media (max-width: 768px) {
            .menu-list {
                flex-direction: column;
            }

            .menu-link {
                width: 100%;
                text-align: center;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Charts Dashboard</h1>
            <p>Interactive Data Visualization with Chart.js</p>
        </div>

        <div class="menu">
            <h3>Select Chart Type:</h3>
            <ul class="menu-list">
                <li><a href="{{ route('charts.index') }}" class="menu-link">All Charts</a></li>
                <li><a href="{{ route('charts.type', 'pie') }}" class="menu-link">Pie</a></li>
                <li><a href="{{ route('charts.type', 'bar') }}" class="menu-link">Bar</a></li>
                <li><a href="{{ route('charts.type', 'line') }}" class="menu-link">Line</a></li>
                <li><a href="{{ route('charts.type', 'doughnut') }}" class="menu-link">Doughnut</a></li>
                <li><a href="{{ route('charts.type', 'scatter') }}" class="menu-link">Scatter</a></li>
                <li><a href="{{ route('charts.type', 'radar') }}" class="menu-link">Radar</a></li>
                <li><a href="{{ route('charts.type', 'bubble') }}" class="menu-link">Bubble</a></li>
            </ul>
        </div>

        <div class="charts-grid">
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

        <footer>
            <p>✨ Built with Laravel and Chart.js</p>
        </footer>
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

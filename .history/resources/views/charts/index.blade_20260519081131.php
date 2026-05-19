<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafikų Demonstracija</title>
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
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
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
            font-size: 1.5em;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .info-box {
            background: #f5f5f5;
            padding: 15px;
            border-left: 4px solid #667eea;
            margin-top: 15px;
            border-radius: 5px;
        }

        .info-box strong {
            color: #667eea;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        footer {
            text-align: center;
            color: white;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Grafikų Demonstracija su Chart.js</h1>

        <div class="charts-grid">
            <!-- Pie Chart -->
            <div class="chart-card">
                <h2 class="chart-title">🥧 Tortinis Grafikas (Pie)</h2>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> Produktų pasiskirstymas
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="chart-card">
                <h2 class="chart-title">📊 Stulpelinis Grafikas (Bar)</h2>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> Mėnesio pardavimas
                </div>
            </div>

            <!-- Line Chart -->
            <div class="chart-card">
                <h2 class="chart-title">📈 Linijinis Grafikas (Line)</h2>
                <div class="chart-container">
                    <canvas id="lineChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> Savaitės augimas
                </div>
            </div>

            <!-- Doughnut Chart -->
            <div class="chart-card">
                <h2 class="chart-title">🍩 Spragėlis Grafikas (Doughnut)</h2>
                <div class="chart-container">
                    <canvas id="doughnutChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> Grupių pasiskirstymas
                </div>
            </div>

            <!-- Scatter Chart -->
            <div class="chart-card">
                <h2 class="chart-title">🔵 Taškinis Grafikas (Scatter)</h2>
                <div class="chart-container">
                    <canvas id="scatterChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> X-Y koordinačių ryšys
                </div>
            </div>

            <!-- Radar Chart -->
            <div class="chart-card">
                <h2 class="chart-title">🎯 Radaro Grafikas (Radar)</h2>
                <div class="chart-container">
                    <canvas id="radarChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> Daugiamačiai parametrai
                </div>
            </div>

            <!-- Bubble Chart -->
            <div class="chart-card full-width">
                <h2 class="chart-title">🫧 Burbulio Grafikas (Bubble)</h2>
                <div class="chart-container" style="height: 350px;">
                    <canvas id="bubbleChart"></canvas>
                </div>
                <div class="info-box">
                    <strong>Duomenys:</strong> Trijų dimensijų duomenys
                </div>
            </div>
        </div>

        <footer>
            <p>✨ Sukurta su Laravel ir Chart.js biblioteka</p>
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
                    label: 'Pardavimas',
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
                    label: 'Augimas',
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
                    label: 'X-Y Ryšys',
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
                            text: 'X reikšmė'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Y reikšmė'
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
                    label: 'Parametrai',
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
                    label: 'Burbulio Duomenys',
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
                            text: 'X ašis'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Y ašis'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>

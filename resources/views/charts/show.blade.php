<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($chartType) }} Chart</title>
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
            max-width: 1000px;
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
            text-transform: capitalize;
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

        .menu-link.active {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .chart-title {
            font-size: 1.5em;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
            text-transform: capitalize;
        }

        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 20px;
        }

        .chart-info {
            background: #f5f5f5;
            padding: 15px;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            font-size: 1em;
            color: #555;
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

            .chart-container {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ ucfirst($chartType) }} Chart</h1>
            <p>Interactive Data Visualization with Chart.js</p>
        </div>

        <div class="menu">
            <h3>Select Chart Type:</h3>
            <ul class="menu-list">
                <li><a href="{{ route('charts.index') }}" class="menu-link">All Charts</a></li>
                <li><a href="{{ route('charts.type', 'pie') }}" class="menu-link {{ $chartType === 'pie' ? 'active' : '' }}">Pie</a></li>
                <li><a href="{{ route('charts.type', 'bar') }}" class="menu-link {{ $chartType === 'bar' ? 'active' : '' }}">Bar</a></li>
                <li><a href="{{ route('charts.type', 'line') }}" class="menu-link {{ $chartType === 'line' ? 'active' : '' }}">Line</a></li>
                <li><a href="{{ route('charts.type', 'doughnut') }}" class="menu-link {{ $chartType === 'doughnut' ? 'active' : '' }}">Doughnut</a></li>
                <li><a href="{{ route('charts.type', 'scatter') }}" class="menu-link {{ $chartType === 'scatter' ? 'active' : '' }}">Scatter</a></li>
                <li><a href="{{ route('charts.type', 'radar') }}" class="menu-link {{ $chartType === 'radar' ? 'active' : '' }}">Radar</a></li>
                <li><a href="{{ route('charts.type', 'bubble') }}" class="menu-link {{ $chartType === 'bubble' ? 'active' : '' }}">Bubble</a></li>
            </ul>
        </div>

        <div class="chart-card">
            <h2 class="chart-title">{{ ucfirst($chartType) }} Chart</h2>
            <div class="chart-container">
                <canvas id="singleChart"></canvas>
            </div>
            <div class="chart-info">
                <strong>Data Points:</strong> {{ count($chartData) }} records | 
                <strong>Chart Type:</strong> {{ ucfirst($chartType) }}
            </div>
        </div>

        <footer>
            <p>✨ Built with Laravel and Chart.js</p>
        </footer>
    </div>

    <script>
        const ctx = document.getElementById('singleChart').getContext('2d');
        const chartType = '{{ $chartType }}';
        let chartConfig = {};

        const labels = [
            @foreach($chartData as $item)
                '{{ $item->name }}',
            @endforeach
        ];

        const values = [
            @foreach($chartData as $item)
                {{ $item->y }},
            @endforeach
        ];

        if (chartType === 'pie' || chartType === 'doughnut') {
            chartConfig = {
                type: chartType,
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: [
                            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                            '#FF9999', '#66B2FF', '#99FF99'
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
            };
        } else if (chartType === 'bar') {
            chartConfig = {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Sales',
                        data: values,
                        backgroundColor: '#667eea',
                        borderColor: '#5568d3',
                        borderWidth: 2,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        }
                    }
                }
            };
        } else if (chartType === 'line') {
            chartConfig = {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Growth',
                        data: values,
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
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        }
                    }
                }
            };
        } else if (chartType === 'scatter') {
            const scatterData = [
                @foreach($chartData as $item)
                    { x: {{ $item->x }}, y: {{ $item->y }} },
                @endforeach
            ];
            chartConfig = {
                type: 'scatter',
                data: {
                    datasets: [{
                        label: 'Data Points',
                        data: scatterData,
                        backgroundColor: '#FF6384',
                        borderColor: '#FF6384',
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            type: 'linear',
                            position: 'bottom',
                            title: { display: true, text: 'X Value' }
                        },
                        y: {
                            title: { display: true, text: 'Y Value' }
                        }
                    }
                }
            };
        } else if (chartType === 'radar') {
            chartConfig = {
                type: 'radar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Parameters',
                        data: values,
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
            };
        } else if (chartType === 'bubble') {
            const bubbleData = [
                @foreach($chartData as $item)
                    { x: {{ $item->x }}, y: {{ $item->y }}, r: {{ ($item->x + $item->y) / 4 }} },
                @endforeach
            ];
            chartConfig = {
                type: 'bubble',
                data: {
                    datasets: [{
                        label: 'Data Bubbles',
                        data: bubbleData,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: '#FF6384',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            type: 'linear',
                            position: 'bottom',
                            title: { display: true, text: 'X Axis' }
                        },
                        y: {
                            title: { display: true, text: 'Y Axis' }
                        }
                    }
                }
            };
        }

        new Chart(ctx, chartConfig);
    </script>
</body>
</html>

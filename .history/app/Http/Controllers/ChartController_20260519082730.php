<?php

namespace App\Http\Controllers;

use App\Models\Chart;
use Illuminate\View\View;

class ChartController extends Controller
{
    private function getChartData()
    {
        return [
            'pieData' => Chart::where('category', 'pie')->get(),
            'barData' => Chart::where('category', 'bar')->get(),
            'lineData' => Chart::where('category', 'line')->get(),
            'scatterData' => Chart::where('category', 'scatter')->get(),
            'doughnutData' => Chart::where('category', 'doughnut')->get(),
            'radarData' => Chart::where('category', 'radar')->get(),
            'bubbleData' => Chart::where('category', 'bubble')->get(),
        ];
    }

    public function index(): View
    {
        $data = $this->getChartData();
        return view('charts.index', $data);
    }

    public function show($type): View
    {
        $chartData = Chart::where('category', $type)->get();
        return view('charts.show', [
            'chartData' => $chartData,
            'chartType' => $type
        ]);
    }
}

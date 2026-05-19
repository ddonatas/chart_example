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

    public function dashboard(): View
    {
        $data = $this->getChartData();
        return view('charts.dashboard', $data);
    }

    public function index(): View
    {
        return $this->dashboard();
    }

    public function show($type): View
    {
        $data = $this->getChartData();
        $data['activeChart'] = $type;
        return view('charts.dashboard', $data);
    }
}

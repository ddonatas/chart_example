<?php

namespace App\Http\Controllers;

use App\Models\Chart;
use Illuminate\View\View;

class ChartController extends Controller
{
    public function dashboard(): View
    {
        $pieData = Chart::where('category', 'pie')->get();
        $barData = Chart::where('category', 'bar')->get();
        $lineData = Chart::where('category', 'line')->get();
        $scatterData = Chart::where('category', 'scatter')->get();
        $doughnutData = Chart::where('category', 'doughnut')->get();
        $radarData = Chart::where('category', 'radar')->get();
        $bubbleData = Chart::where('category', 'bubble')->get();

        return view('charts.dashboard', compact(
            'pieData',
            'barData',
            'lineData',
            'scatterData',
            'doughnutData',
            'radarData',
            'bubbleData'
        ));
    }

    public function index(): View
    {
        return $this->dashboard();
    }

    public function show($type): View
    {
        $pieData = Chart::where('category', 'pie')->get();
        $barData = Chart::where('category', 'bar')->get();
        $lineData = Chart::where('category', 'line')->get();
        $scatterData = Chart::where('category', 'scatter')->get();
        $doughnutData = Chart::where('category', 'doughnut')->get();
        $radarData = Chart::where('category', 'radar')->get();
        $bubbleData = Chart::where('category', 'bubble')->get();

        return view('charts.dashboard', compact(
            'pieData',
            'barData',
            'lineData',
            'scatterData',
            'doughnutData',
            'radarData',
            'bubbleData',
            'activeChart' => $type
        ), ['activeChart' => $type]);
    }
}

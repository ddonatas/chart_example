<?php

namespace App\Http\Controllers;

use App\Models\Chart;
use Illuminate\View\View;

class ChartController extends Controller
{
    public function index(): View
    {
        $charts = Chart::all();
        
        // Grouping data by category
        $pieData = Chart::where('category', 'pie')->get();
        $barData = Chart::where('category', 'bar')->get();
        $lineData = Chart::where('category', 'line')->get();
        $scatterData = Chart::where('category', 'scatter')->get();
        $doughnutData = Chart::where('category', 'doughnut')->get();
        $radarData = Chart::where('category', 'radar')->get();
        $bubbleData = Chart::where('category', 'bubble')->get();

        return view('charts.index', compact(
            'charts',
            'pieData',
            'barData',
            'lineData',
            'scatterData',
            'doughnutData',
            'radarData',
            'bubbleData'
        ));
    }

    public function show($type): View
    {
        $data = Chart::where('category', $type)->get();
        
        return view('charts.show', compact('data', 'type'));
    }
}

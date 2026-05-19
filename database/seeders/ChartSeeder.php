<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pie Chart Data
        $pieData = [
            ['name' => 'Produktas A', 'x' => 1, 'y' => 35, 'category' => 'pie'],
            ['name' => 'Produktas B', 'x' => 2, 'y' => 25, 'category' => 'pie'],
            ['name' => 'Produktas C', 'x' => 3, 'y' => 20, 'category' => 'pie'],
            ['name' => 'Produktas D', 'x' => 4, 'y' => 20, 'category' => 'pie'],
        ];

        // Bar Chart Data
        $barData = [
            ['name' => 'Sausis', 'x' => 1, 'y' => 150, 'category' => 'bar'],
            ['name' => 'Vasaris', 'x' => 2, 'y' => 200, 'category' => 'bar'],
            ['name' => 'Kovas', 'x' => 3, 'y' => 180, 'category' => 'bar'],
            ['name' => 'Balandis', 'x' => 4, 'y' => 220, 'category' => 'bar'],
            ['name' => 'Gegužė', 'x' => 5, 'y' => 250, 'category' => 'bar'],
        ];

        // Line Chart Data
        $lineData = [
            ['name' => 'I savaitė', 'x' => 1, 'y' => 50, 'category' => 'line'],
            ['name' => 'II savaitė', 'x' => 2, 'y' => 75, 'category' => 'line'],
            ['name' => 'III savaitė', 'x' => 3, 'y' => 100, 'category' => 'line'],
            ['name' => 'IV savaitė', 'x' => 4, 'y' => 130, 'category' => 'line'],
        ];

        // Scatter Chart Data
        $scatterData = [
            ['name' => 'Taškas 1', 'x' => 10, 'y' => 20, 'category' => 'scatter'],
            ['name' => 'Taškas 2', 'x' => 20, 'y' => 40, 'category' => 'scatter'],
            ['name' => 'Taškas 3', 'x' => 30, 'y' => 50, 'category' => 'scatter'],
            ['name' => 'Taškas 4', 'x' => 40, 'y' => 60, 'category' => 'scatter'],
            ['name' => 'Taškas 5', 'x' => 50, 'y' => 75, 'category' => 'scatter'],
        ];

        // Doughnut Chart Data
        $doughnutData = [
            ['name' => 'Grupe A', 'x' => 1, 'y' => 45, 'category' => 'doughnut'],
            ['name' => 'Grupe B', 'x' => 2, 'y' => 30, 'category' => 'doughnut'],
            ['name' => 'Grupe C', 'x' => 3, 'y' => 25, 'category' => 'doughnut'],
        ];

        // Radar Chart Data
        $radarData = [
            ['name' => 'Parametras 1', 'x' => 1, 'y' => 70, 'category' => 'radar'],
            ['name' => 'Parametras 2', 'x' => 2, 'y' => 85, 'category' => 'radar'],
            ['name' => 'Parametras 3', 'x' => 3, 'y' => 75, 'category' => 'radar'],
            ['name' => 'Parametras 4', 'x' => 4, 'y' => 90, 'category' => 'radar'],
            ['name' => 'Parametras 5', 'x' => 5, 'y' => 65, 'category' => 'radar'],
        ];

        // Bubble Chart Data
        $bubbleData = [
            ['name' => 'Burbulis 1', 'x' => 15, 'y' => 20, 'category' => 'bubble'],
            ['name' => 'Burbulis 2', 'x' => 25, 'y' => 35, 'category' => 'bubble'],
            ['name' => 'Burbulis 3', 'x' => 35, 'y' => 45, 'category' => 'bubble'],
            ['name' => 'Burbulis 4', 'x' => 45, 'y' => 55, 'category' => 'bubble'],
        ];

        // Merge all data
        $allData = array_merge($pieData, $barData, $lineData, $scatterData, $doughnutData, $radarData, $bubbleData);

        // Add timestamps
        $now = now();
        foreach ($allData as &$item) {
            $item['created_at'] = $now;
            $item['updated_at'] = $now;
        }

        // Insert data
        DB::table('charts')->insert($allData);
    }
}

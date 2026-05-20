<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instacart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
 public function index()
    {
        // 1. Hitung Total (Aman, karena menghasilkan angka murni)
        $totalOrders = Cache::remember('kpi_total_v2', 86400, fn() => Instacart::count());
        
        // 2. Peak Hour (Olah menjadi teks String SEBELUM dimasukkan ke Cache)
        $peakHour = Cache::remember('kpi_peakhour_str', 86400, function() {
            $data = Instacart::select('order_hour_of_day', DB::raw('COUNT(*) as volume'))
                ->groupBy('order_hour_of_day')->orderByDesc('volume')->first();
            return $data->order_hour_of_day . ':00';
        });

        // 3. Top Dept (Olah menjadi teks String SEBELUM dimasukkan ke Cache)
        $topDept = Cache::remember('kpi_topdept_str', 86400, function() {
            $data = Instacart::select('department', DB::raw('COUNT(*) as volume'))
                ->groupBy('department')->orderByDesc('volume')->first();
            return ucfirst($data->department);
        });

        // 4. DSS Logic (Cukup bandingkan teksnya)
        $dssAlert = "Volume transaksi normal. Sistem beroperasi optimal.";
        if (strtolower($topDept) === 'produce') {
            $dssAlert = "Departemen Produce memimpin transaksi. Rekomendasi: re-stocking produk segar dalam 45 menit.";
        }

        // 5. Mengambil data grafik menggunakan Helper function
        $chartData = $this->fetchChartLogic('all');

        return view('dashboard', [
            'totalOrders' => $totalOrders,
            'peakHour' => $peakHour,
            'topDept' => $topDept,
            'dssAlert' => $dssAlert,
            'trendLabels' => $chartData['trendLabels'],
            'trendValues' => $chartData['trendValues'],
            'deptLabels' => $chartData['deptLabels'],
            'deptValues' => $chartData['deptValues']
        ]);
    }
    public function getChartData(Request $request)
    {
        $filter = $request->query('filter', 'all');
        return response()->json($this->fetchChartLogic($filter));
    }

    // Fungsi Helper: Memastikan format Array Murni & Cache tersimpan rapi
    private function fetchChartLogic($filter)
    {
        return Cache::remember("chart_data_v2_{$filter}", 86400, function () use ($filter) {
            $query = Instacart::query();

            if ($filter === 'weekend') {
                $query->whereIn('order_dow', [0, 1]);
            } elseif ($filter === 'weekday') {
                $query->whereIn('order_dow', [2, 3, 4, 5, 6]);
            }

            $trendData = (clone $query)->select('order_hour_of_day', DB::raw('COUNT(*) as volume'))
                ->groupBy('order_hour_of_day')
                ->orderBy('order_hour_of_day')
                ->get();

            $deptData = (clone $query)->select('department', DB::raw('COUNT(*) as volume'))
                ->groupBy('department')
                ->orderByDesc('volume')
                ->limit(4)
                ->get();

            return [
                // Tambahan ->values()->toArray() memastikan format JavaScript tidak pecah
                'trendLabels' => $trendData->pluck('order_hour_of_day')->map(fn($h) => str_pad($h, 2, '0', STR_PAD_LEFT) . ':00')->values()->toArray(),
                'trendValues' => $trendData->pluck('volume')->values()->toArray(),
                'deptLabels' => $deptData->pluck('department')->map(fn($d) => ucfirst($d))->values()->toArray(),
                'deptValues' => $deptData->pluck('volume')->values()->toArray(),
            ];
        });
    }
}
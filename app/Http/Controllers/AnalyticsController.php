<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function index()
    {
        // 1. Ambil Top 10 Produk
        $topProducts = DB::table('dw_instacart')
            ->select('product_name', DB::raw('count(*) as total'))
            ->groupBy('product_name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // 2. Ambil Statistik Reorder
        $reorderStats = DB::table('dw_instacart')
            ->select('reordered', DB::raw('count(*) as count'))
            ->groupBy('reordered')
            ->get();

        // 3. Ambil Total Orders untuk Header
        $totalOrders = DB::table('dw_instacart')->count();

        // Kirim semua ke view
        return view('analytics', compact('topProducts', 'reorderStats', 'totalOrders'));
    }
}
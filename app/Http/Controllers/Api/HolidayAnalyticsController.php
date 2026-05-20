<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Tambahkan ini untuk memanipulasi tanggal   

class HolidayAnalyticsController extends Controller
{
    public function getHolidayImpact(Request $request)
    {
        // 1. Ambil tanggal dari request URL, jika kosong gunakan default 25 Des 2026
        $requestedDate = $request->input('date', '2026-12-25');
        
        // Memecah format 'YYYY-MM-DD' menjadi Tahun, Bulan, dan Hari
        $parsedDate = Carbon::parse($requestedDate);
        $year = $parsedDate->year;
        $month = $parsedDate->month;
        $day = $parsedDate->day;

        // 2. Tembak API Internet (Abstract API)
        // KITA KUNCI 'country' ke 'US' karena dataset Instacart berasal dari Amerika
        $holidayResponse = Http::get('https://holidays.abstractapi.com/v1/', [
            'api_key' => env('ABSTRACT_API_KEY'), 
            'country' => 'US', 
            'year'    => $year,
            'month'   => $month,
            'day'     => $day
        ]);

        if ($holidayResponse->successful()) {
            $holidayData = $holidayResponse->json();

            // 3. Jika Array tidak kosong (Artinya hari tersebut adalah hari libur di US)
            if (!empty($holidayData)) {
                $holidayName = $holidayData[0]['name']; 
                $dateString = $parsedDate->format('Y-m-d');

                // Cek database Instacart lokalmu
                $totalOrders = DB::table('dw_instacart')
                    ->whereDate('created_at', $dateString) 
                    ->count();

                return response()->json([
                    'status' => 'success',
                    'date' => $dateString,
                    'holiday_name' => $holidayName,
                    'total_sales' => $totalOrders,
                    'conclusion' => "Pada perayaan " . $holidayName . " di US, sistem mencatat " . number_format($totalOrders) . " total transaksi pesanan."
                ]);
            }
        }

        // 4. Jika bukan hari libur
        return response()->json([
            'status' => 'error',
            'message' => 'Tidak ada libur nasional di US pada tanggal ini.'
        ], 404);
    }
}
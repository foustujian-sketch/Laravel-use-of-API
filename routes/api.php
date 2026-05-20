<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB; 

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\Api\HolidayAnalyticsController;

Route::get('/holiday-sales', [HolidayAnalyticsController::class, 'getHolidayImpact']);

Route::get('/user-transactions', function () {
    $data = DB::table('dw_instacart')
        ->join('users', 'dw_instacart.user_id', '=', 'users.id')
        ->select('dw_instacart.id', 'users.name as customer_name', 'dw_instacart.product_name', 'dw_instacart.department')
        ->limit(3)
        ->get();

    return response()->json([
        'status' => 'success',
        'message' => 'Data gabungan dari tabel users dan dw_instacart berhasil diambil',
        'data' => $data
    ]);
});
<?php

use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('user', function (Request $request) {
    return response()->json([
        'success' => 'Mtnp'
    ]);
});

// Route::get('tickets', function () {
//     return response()->json([
//         'success' => 'Mantap'
//     ]);
// });

// Route untuk Kiosk (Ambil Antrian)
Route::post('/tickets/take', [TicketController::class, 'takeQueue']);

// Route untuk Admin (Panggil, Statistik, dll)
Route::post('/tickets/call-next', [TicketController::class, 'callNext']);

Route::get('/tickets/stats', [TicketController::class, 'dashboardStats']);
Route::get('/tickets/history', [TicketController::class, 'history']);
Route::post('/tickets/update-status', [TicketController::class, 'updateStatus']);
Route::get('/tickets/current', [TicketController::class, 'current']);

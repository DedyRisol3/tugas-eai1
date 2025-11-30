<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

// Endpoint untuk Kiosk/User mengambil antrian
Route::post('/queue/take', function () {
    try {
        // Teruskan request ke Service Queue
        $response = Http::timeout(2)->post('http://127.0.0.1:8001/api/tickets/take', request()->all());
        return response()->json($response->json(), $response->status());
    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'message' => 'Layanan Antrian sedang sibuk, silakan coba sesaat lagi.',
            'debug' => $e->getMessage()
        ], 503);
    }
});

// Endpoint untuk Admin memanggil antrian berikutnya
Route::post('/admin/call-next', function () {
    try {
        // Teruskan request ke Service Queue (karena logic panggil ada di TicketController)
        // Note: Pastikan TicketController punya method callNext
        $response = Http::timeout(2)->post('http://service-queue:8001/api/tickets/call-next', request()->all());
        return response()->json($response->json(), $response->status());
    } catch (\Exception $e) {
        return response()->json(['error' => 'Gagal memanggil antrian'], 503);
    }
});

// Endpoint untuk Display mendapatkan data saat ini (saat baru reload)
Route::get('/queue/current', function () {
    try {
        $response = Http::timeout(2)->get('http://service-queue:8001/api/tickets/current');
        return response()->json($response->json(), $response->status());
    } catch (\Exception $e) {
        return response()->json([], 200); // Return kosong jika gagal
    }
});

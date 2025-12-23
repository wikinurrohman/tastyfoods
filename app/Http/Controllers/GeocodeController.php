<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    public function geocode(Request $request)
    {
        $address = $request->query('address');

        if (!$address || strlen($address) < 5) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Alamat tidak valid.',
            ], 400);
        }

        $apiKey = env('GOOGLE_MAPS_API_KEY'); // <- Pastikan API Key ada di .env

        $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
            'address' => $address,
            'key' => $apiKey,
        ]);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([
            'status' => 'ERROR',
            'message' => 'Gagal mengambil data dari Google Maps.',
        ], 500);
    }
}

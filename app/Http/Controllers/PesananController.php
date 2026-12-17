<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class PesananController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    /**
     * Menampilkan halaman form pesanan dengan daftar provinsi dari API Wilayah Indonesia.
     */
    public function create(): View
    {
        $provinsi = [];
        $apiUnavailable = false;

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/provinces.json");

            if ($res->successful() && is_array($res->json())) {
                $provinsi = $res->json();
            } else {
                $apiUnavailable = true;
            }
        } catch (Throwable) {
            $apiUnavailable = true;
        }

        $products = Product::orderBy('name')->get();

        return view('pesan', compact('provinsi', 'products', 'apiUnavailable'));
    }

    /**
     * Mengembalikan daftar kota/kabupaten berdasarkan ID provinsi dalam format JSON.
     */
    public function kota(string $idProvinsi): JsonResponse
    {
        if (! ctype_digit($idProvinsi)) {
            return response()->json([]);
        }

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/regencies/{$idProvinsi}.json");

            return response()->json(
                $res->successful() && is_array($res->json()) ? $res->json() : []
            );
        } catch (Throwable) {
            return response()->json([]);
        }
    }
}

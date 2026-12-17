<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class HomeController extends Controller
{
    /**
     * Landing page: produk unggulan, daftar kategori, dan banner cuaca Jakarta.
     */
    public function index(): View
    {
        $featured = Product::where('is_featured', true)->latest()->take(4)->get();

        $counts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $suhu = null;
        $angin = null;

        try {
            $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
                $angin = $res->json('current.wind_speed_10m');
            }
        } catch (Throwable) {
            $suhu = null;
            $angin = null;
        }

        return view('home', [
            'featured' => $featured,
            'counts' => $counts,
            'totalProducts' => Product::count(),
            'suhu' => $suhu,
            'angin' => $angin,
        ]);
    }
}

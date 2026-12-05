<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class AppManifestController extends Controller
{
    public function show(): JsonResponse
    {
        $setting = Setting::query()->first();
        $name = $setting?->store_name ?: 'Skincare POS';

        return response()->json([
            'id' => '/',
            'name' => $name,
            'short_name' => mb_substr($name, 0, 18),
            'description' => 'Aplikasi kasir dan manajemen toko skincare',
            'start_url' => '/?source=installed-app',
            'scope' => '/',
            'display' => 'standalone',
            'background_color' => '#fdfbf7',
            'theme_color' => $setting?->primary_color ?: '#c78b7d',
            'icons' => [[
                'src' => asset('app-icon.svg'),
                'sizes' => 'any',
                'type' => 'image/svg+xml',
                'purpose' => 'any maskable',
            ]],
        ])->header('Content-Type', 'application/manifest+json');
    }
}

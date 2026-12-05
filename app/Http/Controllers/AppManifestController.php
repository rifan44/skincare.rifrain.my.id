<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AppManifestController extends Controller
{
    public function show(): JsonResponse
    {
        $setting = Setting::query()->first();
        $name = $setting?->store_name ?: 'Skincare POS';
        $iconPath = $setting?->logo;
        // Root-relative URLs keep the icon on the same HTTPS origin as the installed app.
        $iconUrl = $iconPath ? '/storage/'.$iconPath : '/app-icon.svg';
        $iconType = $iconPath
            ? (Storage::disk('public')->mimeType($iconPath) ?: 'image/png')
            : 'image/svg+xml';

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
                'src' => $iconUrl,
                'sizes' => 'any',
                'type' => $iconType,
                'purpose' => 'any',
            ]],
        ])->header('Content-Type', 'application/manifest+json')
            ->header('Cache-Control', 'no-cache, max-age=0, must-revalidate');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const VIDEO_KEY = 'display_video_url';
    private const DEFAULT_VIDEO =
        'https://www.youtube.com/embed/2_VuNuTHGsg?autoplay=1&mute=1&controls=0&showinfo=0&rel=0&loop=1&playlist=2_VuNuTHGsg&modestbranding=1';

    public function publicVideo(): JsonResponse
    {
        $value = Setting::value(self::VIDEO_KEY, self::DEFAULT_VIDEO);

        return $this->withCors(response()->json([
            'status' => 'success',
            'data' => [
                'value' => $value,
            ],
        ]));
    }

    public function updateVideo(Request $request): JsonResponse
    {
        $data = $request->validate([
            'value' => ['required', 'url'],
        ]);

        $setting = Setting::setValue(self::VIDEO_KEY, $data['value']);

        return $this->withCors(response()->json([
            'status' => 'success',
            'data' => [
                'value' => $setting->value,
            ],
        ]));
    }

    private function withCors(JsonResponse $response): JsonResponse
    {
        return $response
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET,PUT')
            ->header(
                'Access-Control-Allow-Headers',
                'Content-Type, X-Requested-With, X-CSRF-TOKEN'
            );
    }
}

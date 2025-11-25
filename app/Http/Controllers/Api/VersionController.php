<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppVersion;
use Illuminate\Http\Request;

class VersionController extends Controller
{
    /**
     * GET /api/latest-version
     * Query params (optional):
     *   - app_name : the internal app_name stored in app_versions.app_name (e.g. "RPA24Integrator")
     *
     * Response 200:
     * {
     *   "version": "5.0.0.0",
     *   "download_url": "https://example.com/storage/downloads/..",
     *   "changelog": [...],
     *   "released_at": "2025-11-25T..."
     * }
     *
     * 404: when no version found for the requested app_name
     */
    public function latest(Request $request)
    {
        // prefer explicit app_name query param; fallback to env default
        $appName = $request->query('app_name') ?? env('DEFAULT_APP_NAME', 'RPA24Integrator');

        // find latest *stable* version for that app name
        $version = AppVersion::where('app_name', $appName)
            ->where('is_stable', true)
            ->orderByDesc('released_at')
            ->first();

        if (!$version) {
            return response()->json([
                'message' => 'No version found for app: ' . $appName
            ], 404);
        }

        return response()->json([
            'version'      => $version->version,
            'download_url' => $version->download_url,
            'changelog'    => $version->changelog,
            'released_at'  => $version->released_at?->toIso8601String()
        ]);
    }
}
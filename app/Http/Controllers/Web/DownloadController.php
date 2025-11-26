<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AppVersion;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $products = AppVersion::getProducts();
        
        $selectedProduct = $request->input('product', 'all');
        
        $versionsQuery = AppVersion::query();
        
        if ($selectedProduct !== 'all') {
            $versionsQuery->where('app_name', $selectedProduct);
        }
        
        $versions = $versionsQuery->orderBy('released_at', 'desc')->get();
        
        // Group versions by product
        $versionsByProduct = $versions->groupBy('app_name');
        
        return view('downloads', compact('products', 'versionsByProduct', 'selectedProduct'));
    }

    public function download($id)
    {
        $version = AppVersion::findOrFail($id);
    
        // If you store files at public_html/downloads/<filename>
        $filePath = public_path('downloads/' . ltrim($version->file_path, '/'));
    
        if (! file_exists($filePath)) {
            // Helpful debug for logs in case of future 404s
            \Log::warning('Download file not found', ['id' => $id, 'expected' => $filePath]);
            abort(404, 'File not found');
        }
    
        return response()->download(
            $filePath,
            "{$version->app_name}-{$version->version}.exe"
        );
    }
}
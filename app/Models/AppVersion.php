<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppVersion extends Model
{
    protected $fillable = [
        'version',
        'app_name',
        'product_display_name',
        'product_description',
        'changelog',
        'file_path',
        'file_size',
        'released_at',
        'is_stable',
    ];

    protected $casts = [
        'changelog' => 'array',
        'released_at' => 'datetime',
        'is_stable' => 'boolean',
    ];

    public function getDownloadUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    public function getFileSizeFormattedAttribute()
    {
        if (!$this->file_size) return 'N/A';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }
        
        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    public function getProductNameAttribute()
    {
        return $this->product_display_name ?? $this->app_name;
    }

    // Get unique products with their latest version info
    public static function getProducts()
    {
        return self::select('app_name', 'product_display_name', 'product_description')
            ->selectRaw('COUNT(*) as version_count')
            ->selectRaw('MAX(released_at) as latest_release')
            ->groupBy('app_name', 'product_display_name', 'product_description')
            ->orderBy('app_name')
            ->get()
            ->map(function ($product) {
                return [
                    'app_name' => $product->app_name,
                    'display_name' => $product->product_display_name ?? $product->app_name,
                    'description' => $product->product_description,
                    'version_count' => $product->version_count,
                    'latest_release' => $product->latest_release,
                ];
            });
    }
}
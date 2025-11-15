<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LicenseScheduledChange extends Model
{
    protected $fillable = ['license_id','apply_at','payload','applied_at'];
    protected $casts = [
        'payload'  => 'array',
        'apply_at' => 'datetime',
        'applied_at' => 'datetime',
    ];

    public function license() { return $this->belongsTo(License::class); }
}
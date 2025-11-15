<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pack extends Model
{
    protected $fillable = ['product_id','name','slug', 'price_monthly_dzd',];

    protected $casts = [
        'price_monthly_dzd' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class)->withTimestamps();
    }

    public function slots(): HasMany
    {
        return $this->hasMany(\App\Models\Slot::class);
    }

    public function shareKeys(): HasMany
    {
        return $this->hasMany(\App\Models\ShareKey::class);
    }

    public function monthlyPrice(): int
    {
        return (int) $this->price_monthly_dzd;
    }
}

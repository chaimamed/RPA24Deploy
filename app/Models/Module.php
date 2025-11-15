<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Module extends Model
{
    protected $fillable = ['product_id','name','slug'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function packs(): BelongsToMany
    {
        return $this->belongsToMany(Pack::class)->withTimestamps();
    }
}

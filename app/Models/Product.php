<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name','slug'];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function packs(): HasMany
    {
        return $this->hasMany(Pack::class);
    }
}

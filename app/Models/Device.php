<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $fillable = [
        'owner_user_id','machine_name','display_name','os_version','app_version','fingerprint','cpu_hash','macs_hash','primary_mac','extra'
    ];

    protected $casts = ['extra' => 'array'];

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function slots(): HasMany   { return $this->hasMany(Slot::class); }
    public function getDisplayNameAttribute(): string
    {
        return $this->attributes['display_name']
            ?? $this->attributes['machine_name']
            ?? ('Device #'.$this->id);
    }

}

<?php

namespace App\Models;

use App\Enums\LicenseStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 */
class License extends Model
{
    protected $fillable = [
        'user_id','product_id','license_no','start_date','end_date','status','total_paid_dzd'
    ];

    protected $casts = [
        'start_date' => 'date', 
        'end_date'   => 'date',
        'status'     => LicenseStatus::class,
        'total_paid_dzd' => 'integer',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function slots(): HasMany { return $this->hasMany(Slot::class); }

    public function scopeActive($q)  { return $q->where('status', LicenseStatus::Active); }
    public function scopeExpired($q) { return $q->where('status', LicenseStatus::Expired); }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->status === LicenseStatus::Active
            && now()->diffInDays($this->end_date, false) <= 30
            && now()->lte($this->end_date);
    }

    public function getDaysRemainingAttribute(): ?int
    {
        return now()->gt($this->end_date) ? 0 : now()->diffInDays($this->end_date, false);
    }

    // If you keep user-level blocking rather than LicenseStatus::Blocked
    public function getIsBlockedAttribute(): bool
    {
        return (optional($this->user)->status ?? 'active') === 'blocked';
    }
}
<?php

namespace App\Models;

use App\Enums\SlotStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Slot extends Model
{
    protected $fillable = [
        'license_id','pack_id','owner_user_id','assignee_user_id','device_id',
        'status','activated_at','blocked_at', 'blocked_prev_status'
    ];

    protected $casts = [
        'status'       => SlotStatus::class,
        'activated_at' => 'datetime',
        'blocked_at'   => 'datetime',
        'blocked_prev_status'  => 'string',
    ];

    public function license(): BelongsTo { return $this->belongsTo(License::class); }
    public function pack(): BelongsTo { return $this->belongsTo(Pack::class); }
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assignee_user_id'); }
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
    public function pcChangeRequests() { return $this->hasMany(\App\Models\PcChangeRequest::class); }

        /* Scopes */
    public function scopeFree($q)     { return $q->where('status', SlotStatus::Free); }
    public function scopeActive($q)   { return $q->where('status', SlotStatus::Active); }
    public function scopeBlocked($q)  { return $q->where('status', SlotStatus::Blocked); }
    public function scopeOwnedBy($q, $userId){ return $q->where('owner_user_id', $userId); }
}
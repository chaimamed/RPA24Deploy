<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PcChangeRequest extends Model
{
    protected $fillable = [
        'slot_id',
        'requester_user_id',
        'owner_user_id',
        'status',              // 'pending'|'approved'|'rejected'|'auto_approved'
        'previous_changes',
        'old_device_name',
        'old_primary_mac',
        'old_fingerprint',
        'note',
        'decider_user_id',
        'decided_at',
        'decision_reason'
    ];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public function slot(): BelongsTo { return $this->belongsTo(Slot::class); }
    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requester_user_id'); }
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function decider(): BelongsTo { return $this->belongsTo(User::class, 'decider_user_id'); }
    public function scopePending($q){ return $q->where('status','pending'); }
}
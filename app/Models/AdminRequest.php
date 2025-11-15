<?php

namespace App\Models;

use App\Enums\RequestStatus;
use App\Enums\AdminRequestType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminRequest extends Model
{
    protected $fillable = ['user_id','product_id','type','payload','status','canceled_at','decided_at', 'decided_by_admin_id'];
    protected $casts = [
        'payload' => 'array',
        'status'  => RequestStatus::class,
        'canceled_at' => 'datetime',
        'decided_at'  => 'datetime',
        //'type'      => AdminRequestType::class,
    ];

    public function user(): BelongsTo    { return $this->belongsTo(User::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function decider(): BelongsTo { return $this->belongsTo(User::class, 'decided_by_admin_id'); }

    /* Handy scopes */
    public function scopePending($q) { return $q->where('status', RequestStatus::Pending); }
    public function scopeRejected($q){ return $q->where('status', RequestStatus::Rejected); }
    public function scopeApproved($q){ return $q->where('status', RequestStatus::Approved); }
}
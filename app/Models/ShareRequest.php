<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShareRequest extends Model
{
    protected $fillable = ['requester_user_id','share_key_id','status','decided_at','decided_by_owner'];
    protected $casts    = ['status'=>RequestStatus::class,'decided_at'=>'datetime'];

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requester_user_id'); }
    public function shareKey(): BelongsTo { return $this->belongsTo(ShareKey::class); }
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'decided_by_owner'); }
}
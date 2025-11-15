<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class ShareKey extends Model
{
    protected $fillable = ['owner_user_id','product_id','pack_id','token_hash','revoked_at','max_uses','uses_count', 'token_plain', 'token_encrypted'];
    protected $casts = ['revoked_at'=>'datetime', 'token_plain' => 'encrypted', 'token_encrypted' => 'string'];

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function pack(): BelongsTo { return $this->belongsTo(Pack::class); }
    public function shareRequests(): HasMany { return $this->hasMany(ShareRequest::class); }
    public function getRemainingUsesAttribute(): ?int
    {
        return is_null($this->max_uses) ? null : max(0, $this->max_uses - $this->uses_count);
    }
    public function getPlainTokenAttribute(): ?string
    {
        return $this->token_plain;
    }
}
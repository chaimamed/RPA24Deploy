<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    protected $fillable = ['user_id','type','payload','is_read'];
    protected $casts = ['payload' => 'array', 'is_read' => 'boolean'];
    public function user(){ return $this->belongsTo(User::class); }

    public function scopeUnread($q){ return $q->where('is_read', false); }
    public function scopeFor($q, $userId){ return $q->where('user_id', $userId); }
}
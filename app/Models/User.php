<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name','last_name','username','phone',
        'email','password','role','status', 'partner_percentage', 'rights',
        'date_of_birth','occupation','society',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'rights'            => 'array',
            'partner_percentage' => 'integer',
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    public function licenses(): HasMany          { return $this->hasMany(License::class); }
    public function slotsOwned(): HasMany        { return $this->hasMany(Slot::class, 'owner_user_id'); }
    public function slotsAssigned(): HasMany     { return $this->hasMany(Slot::class, 'assignee_user_id'); }
    public function adminRequests(): HasMany     { return $this->hasMany(AdminRequest::class); }
    public function shareKeys(): HasMany         { return $this->hasMany(ShareKey::class, 'owner_user_id'); }
    public function shareRequestsMade(): HasMany { return $this->hasMany(ShareRequest::class, 'requester_user_id'); }
    public function notifications(): HasMany     { return $this->hasMany(UserNotification::class); }
    public function transactionsAsClient(): HasMany { return $this->hasMany(Transaction::class, 'client_id'); }
    public function transactionsAsAdmin(): HasMany  { return $this->hasMany(Transaction::class, 'admin_id'); }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
    public function scopeActive($q){ return $q->where('status','active'); }
    public function scopeBlocked($q){ return $q->where('status','blocked'); }
    public function scopeAdmins($q){ return $q->whereIn('role',['admin','superadmin']); }
}

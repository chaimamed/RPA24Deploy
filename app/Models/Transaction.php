<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Transaction extends Model
{
    protected $fillable = [
        'client_id','admin_id','product_id','pack_id','type',
        'quantity','unit_price_monthly_dzd','unit_price_daily_dzd',
        'duration_months','duration_days','total_amount',
        'expense_category','description','transaction_date',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    public function client()  { return $this->belongsTo(User::class, 'client_id'); }
    public function product() { return $this->belongsTo(Product::class); }
    public function admin(): BelongsTo  { return $this->belongsTo(User::class, 'admin_id'); }
    public function pack()    { return $this->belongsTo(Pack::class); }
}
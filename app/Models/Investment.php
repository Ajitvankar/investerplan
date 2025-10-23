<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    /** @use HasFactory<\Database\Factories\InvestmentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'network_fees',
        'transaction_id',
        'status',
        'locking_period',
        'start_date',
        'end_date',
        'intrest_rate',
        'intrest_earn'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}

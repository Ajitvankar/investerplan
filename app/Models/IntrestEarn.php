<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntrestEarn extends Model
{
    /** @use HasFactory<\Database\Factories\IntrestEarnFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'investment_id',
        'intrest_earn'
    ];    

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function investment()
    {
        return $this->belongsTo(Investment::class, 'investment_id');
    }
}

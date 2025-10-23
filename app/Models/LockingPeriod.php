<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LockingPeriod extends Model
{
    /** @use HasFactory<\Database\Factories\LockingPeriodFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'duration',
        'amount_range',
        'rate'
    ];
}

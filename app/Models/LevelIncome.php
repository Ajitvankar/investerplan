<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelIncome extends Model
{
    /** @use HasFactory<\Database\Factories\LevelIncomeFactory> */
    use HasFactory;

    protected $fillable = ['user_id','invester_id','amount']; 
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoWallet extends Model
{
    /** @use HasFactory<\Database\Factories\CryptoWalletFactory> */
    use HasFactory;

    protected $fillable = [
        'company_name',
        'coin',
        'network',
        'network_fees',
        'wallet_address',
        'wallet_qr'
    ];
}

<?php 
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\LevelsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\LockingPeriodController;
use App\Http\Controllers\CryptoWalletController;

Route::apiResource('levels', LevelsController::class);
Route::apiResource('investment', InvestmentController::class);
Route::apiResource('transaction', TransactionController::class);
Route::apiResource('withdrawal', WithdrawalController::class);
Route::apiResource('locking-period', LockingPeriodController::class);
Route::apiResource('crypto-wallet', CryptoWalletController::class);
Route::get('/getwalletlist', [CryptoWalletController::class, 'getWalletList']);
Route::get('/getLockingPeriod', [LockingPeriodController::class, 'getLockingPeriod']);// Binance
Route::get('/payment/checkDepositStatus/{txtid}', [PaymentController::class, 'checkDepositStatus']);
Route::get('/generateIntrest', [InvestmentController::class, 'generateIntrest']);
Route::get('/manualgenerateIntrest', [InvestmentController::class, 'manualgenerateIntrest']);

// Dashboard Cards 
Route::get('/totalInvestment/{id}', [InvestmentController::class, 'totalInvestment']);
Route::post('/updateKyc', [InvestmentController::class, 'updateKyc']);
Route::get('/users', [InvestmentController::class, 'users']);
Route::get('/updateUserKyc', [InvestmentController::class, 'updateUserKyc']);
Route::get('/levelUser', [LevelsController::class, 'levelUser']);

?>
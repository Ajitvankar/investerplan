<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Levels;
use Illuminate\Support\Facades\DB;
use App\Models\Investment;
use App\Models\LevelIncome;
use App\Mail\InvestmentMail;
use App\Mail\LevelincomeMail;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    // Check Binance Deposit status
    public function checkDepositStatus($txtid)
    {
        $coin = 'USDT';
        $network = 'TRX';

        $apiKey = env('BINANCE_API_KEY');
        $apiSecret = env('BINANCE_API_SECRET');
        $baseUrl = 'https://api.binance.com';

        $timestamp = round(microtime(true) * 1000);
        // $datetime = \Carbon\Carbon::createFromTimestampMs($timestamp, 'UTC');
        // $timestamp = $datetime->toDateTimeString();

        $serverTimeResponse = Http::get('https://api.binance.com/api/v3/time');
        $serverTime = $serverTimeResponse->json()['serverTime'];

        // Use Binance server time as timestamp
        $timestamp = $serverTime;
        $recvWindow = 60000;
        // Build query string (must NOT be null/empty)
        $params = [
            'coin'       => $coin,
            'network'    => $network,
            'timestamp'  => $timestamp,
            'recvWindow' => $recvWindow,
        ];

        $query = http_build_query($params);
        // $query = "coin={$coin}&network={$network}&timestamp={$timestamp}&recvWindow={$recvWindow}";

        // Generate HMAC SHA256 signature
        $signature = hash_hmac('sha256', $query, $apiSecret);

        $url = $baseUrl . "/sapi/v1/capital/deposit/hisrec?{$query}&signature={$signature}";

        $response = Http::withHeaders([
            'X-MBX-APIKEY' => $apiKey
        ])->get($url);

        if ($response->failed()) {
            return [
                'success' => false,
                'error' => $response->json()
            ];
        }
        
        DB::beginTransaction();
        try{
            $Investment = Investment::where('status','pending');
            if($txtid!='all'){
                $Investment = $Investment->where('transaction_id',$txtid);
            }
            // $Investment = $Investment->whereIn('id',[12]);
            $Investment = $Investment->get();
            if($Investment){
                foreach($Investment as $k => $ivalue){
                    if($response->json()){
                        foreach($response->json() as $key => $val){
                            $binanceTransactionId = '';
                            if (str_contains($val['txId'], "Off-chain transfer")) {
                                    $txt = explode('transfer ',$val['txId']);
                                    $binanceTransactionId = trim($txt[1]);
                                }else{
                                    $binanceTransactionId = $val['txId'];
                                }
                            
                            if($ivalue->transaction_id == $binanceTransactionId && ($ivalue->amount + $ivalue->network_fees) == $val['amount']){
                                $ivalue->status = 'Success';
                                $ivalue->update();

                                Transaction::create(['user_id'=>$ivalue->user_id,'amount'=>$ivalue->amount,'status'=>'credited','type'=>'Investment']);
                                $user_detail = User::find($ivalue->user_id);
                                // $user_detail->increment('wallet', $ivalue->amount);

                                Mail::to($user_detail->email)->send(new InvestmentMail($ivalue,$user_detail));

                                $Levels = Levels::get();
                                $levelbyUserId = $user_detail->parent_id;
                                foreach($Levels as $key => $level){
                                    $rate = $level->rate;
                                    $commission = ($ivalue->amount * $rate) / 100;
                                    $User = User::where('id',$levelbyUserId)->first();
                                    if($User){
                                        $User->increment('wallet', $commission);
                                        $levelincome = ['user_id'=>$User->id,'invester_id'=>$ivalue->user_id,'amount'=>$commission];
                                        LevelIncome::create($levelincome);
                                        Transaction::create(['user_id'=>$User->id,'amount'=>$commission,'status'=>'credited','type'=>'Level','level_user_id'=>$ivalue->user_id]);
                                        $levelbyUserId = $User->parent_id;
                                        Mail::to($User->email)->send(new LevelincomeMail($levelincome,$User));
                                    }
                                }
                            }
                        }
                    }
                }
            }
            DB::commit(); 

            if($txtid!='all'){
                $Investmentcheckstatus = Investment::where('status','pending')
                ->where('transaction_id',$txtid)->get()->first();
                
                if(!empty($Investmentcheckstatus) && $Investmentcheckstatus->status=='Pending'){
                    return [
                        'success' => false,
                        'data' => $response->json()
                    ];
                }
            }

            return [
                'success' => true,
                'data' => $response->json()
            ];
        }catch(\Exception $e){
            DB::rollBack(); // ❌ rollback if error happens
        }       

        if ($response->failed()) {
            return [
                'success' => false,
                'error' => []
            ];
        }
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }
}

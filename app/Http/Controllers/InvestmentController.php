<?php

namespace App\Http\Controllers;

use GrahamCampbell\ResultType\Success;
use Illuminate\Support\Facades\DB;
use App\Models\Investment;
use App\Http\Requests\StoreInvestmentRequest;
use App\Http\Requests\UpdateInvestmentRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\Levels;
use App\Models\IntrestEarn;
use App\Models\withdrawal;
use App\Mail\IncomeintrestMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class InvestmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user_id = $request->get('user_id');
        $perPage = $request->get('per_page', 10);
        return Investment::where('user_id',$user_id)->with('user')->orderBy('id','desc')->paginate($perPage);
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
    public function store(StoreInvestmentRequest $request)
    {
        DB::beginTransaction();
        try{
            $data = $request->all();
            $user_id = Auth::id();
            $user = Auth::user();
            $data['user_id'] = $user_id;
            $data['transaction_id'] = $request->transaction_id;
            $data['status'] = 'Pending';
            $data['locking_period'] = $request->locking_period;
            $data['start_date'] = $request->start_date;
            $data['end_date'] = $request->end_date;
            $data['intrest_rate'] = $request->intrest_rate;
            $Investment = Investment::where('transaction_id',$request->transaction_id)->get()->first();
            if(!empty($Investment)){
                return response()->json(['status'=>'failed','message'=>'Dublicate transaction id used']);
            }
            $Investment = Investment::create($data);

            DB::commit(); 
        }catch(\Exception $e){
            DB::rollBack(); // ❌ rollback if error happens
        }       
        // return redirect('/investment');
        return response()->json($Investment);
    }

    // Generate daily Intrest rate on investment
    public function generateIntrest()
    {
        $today = date('l'); // Full name of the day (e.g., Monday, Tuesday...)
        if ($today === 'Saturday' || $today === 'Sunday') {
            echo 'Skip this two days';
            echo "Today is weekend ($today)";
        } else {
            DB::beginTransaction();
            try{
                $Investment = Investment::where('status','Success')->get();
                if($Investment){
                    foreach($Investment as $key => $invest){
                        $intrestEarn = ($invest->amount * $invest->intrest_rate) / 100;
                        $invest->increment('intrest_earn', $intrestEarn);
                        IntrestEarn::create(['user_id'=>$invest->user_id,'investment_id'=>$invest->id,'intrest_earn'=>$intrestEarn]);
                        $User = User::where('id',$invest->user_id)->first();
                        if($User){
                            $User->increment('wallet', $intrestEarn);
                            Transaction::create(['user_id'=>$User->id,'amount'=>$intrestEarn,'status'=>'credited','type'=>'Intrest']);
                            $intrestIncome = ['amount'=>$intrestEarn];
                            Mail::to($User->email)->send(new IncomeintrestMail($intrestIncome,$User));
                        }
                    }
                }
            DB::commit(); 
            }catch(\Exception $e){
                DB::rollBack(); // ❌ rollback if error happens
            }
        }
               
        // return redirect('/investment');
        return response()->json(['status'=>"Success",'message'=>"Record Updated"]);
    }

    public function totalInvestment($id)
    {
        $user = User::find($id);
        $totalInvester = 0;
        $withrowalRequest = 0;
        $withrowalamount = 0;
        if($user->role == 'admin'){
            $totalInvester = User::where('role','user')->count();
            $withrowalRequest = withdrawal::where('status','pending')->count();
            $withrowalamount = withdrawal::where('status','pending')->sum('amount');
            $Investment = Investment::where('status','Success')->get()->sum('amount');
            $intrestEarn = IntrestEarn::get()->sum('intrest_earn');
            $LevelEarning = Transaction::where('type','Level')->where('status','credited')->sum('amount');
        }else{
            $withrowalRequest = withdrawal::where('user_id',$id)->where('status','pending')->count();
            $withrowalamount = withdrawal::where('user_id',$id)->where('status','pending')->sum('amount');
            $Investment = Investment::where('user_id',$id)->where('status','Success')->get()->sum('amount');
            $intrestEarn = IntrestEarn::where('user_id',$id)->get()->sum('intrest_earn');
            $LevelEarning = Transaction::where('user_id',$id)->where('type','Level')->where('status','credited')->sum('amount');
        }
        
        $retrunarray = [
            'status'=>"Success",
            'message'=>"Record Fetched",
            'totalInvestment'=>$Investment,
            'intrestEarn'=>$intrestEarn,
            'LevelEarning'=>$LevelEarning,
            'totalInvester'=>$totalInvester,
            'withrowalRequest'=>$withrowalRequest,
            'withrowalamount' => $withrowalamount
        ];
        return response()->json($retrunarray);
    }

    // Update KYC
    public function updateKyc(REQUEST $request)
    {
        $request->validate([
            'country' => 'required|string',
            'document_type' => 'required|string',
            'document_number' => 'required|string|max:50',
            'front_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'back_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // store images
        $frontPath = $request->file('front_photo')->store('kyc_docs', 'public');
        $backPath = $request->file('back_photo')->store('kyc_docs', 'public');

        // save to DB
        $kyc = User::find($request->user_id);
        $kyc->country = $request->country;
        $kyc->document_type = $request->document_type;
        $kyc->document_number = $request->document_number;
        $kyc->front_photo = "/public/storage/" . $frontPath;
        $kyc->back_photo = "/public/storage/" . $backPath;
        $kyc->kyc = 0;
        $kyc->update();

        return response()->json([
            'message' => 'KYC submitted successfully',
            'data' => $kyc
        ], 201);
    }

    // Fetch Users list
    public function users(Request $request)
    {
        $user_id = $request->get('user_id');
        $perPage = $request->get('per_page', 10);
        return User::orderBy('id','desc')->paginate($perPage);
    }

    // Update KYC detail
    public function updateUserKyc(Request $request){
        $user_id = $request->get('user_id');
        $action = $request->get('action');
        $user = User::find($user_id);
        $user->kyc = $action;
        $user->update();
        return response()->json([
            'message' => 'KYC updated successfully',
            'data' => $user
        ], 200);
    }
    /**
     * Display the specified resource.
     */
    public function show(Investment $investment)
    {
        return response()->json($investment);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Investment $investment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvestmentRequest $request, Investment $investment)
    {
        $investment->update($request->all());
        return response()->json($investment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Investment $investment)
    {
        $investment->delete();
        return response()->json(null, 204);
    }

    public function manualgenerateIntrest()
    {
        // exit;
        DB::beginTransaction();

        try {
            $investments = Investment::where('status', 'Success')->where('id',15)->get();
            $today = Carbon::today();
            // $today = Carbon::parse('2025-07-14');

            foreach ($investments as $invest) {
                $startDate = Carbon::parse($invest->start_date);
                $endDate   = $invest->end_date ? Carbon::parse($invest->end_date) : $today;

                if ($endDate->greaterThan($today)) {
                    $endDate = $today;
                }

                $period = CarbonPeriod::create($startDate, $endDate);

                // Daily interest amount
                $dailyInterest = ($invest->amount * $invest->intrest_rate) / 100;

                foreach ($period as $date) {
                    // Skip weekends
                    if ($date->isWeekend()) {
                        continue;
                    }

                    // Check if already credited for this date to avoid duplication
                    $alreadyCredited = IntrestEarn::where('investment_id', $invest->id)
                        ->whereDate('created_at', $date->format('Y-m-d'))
                        ->exists();

                    if ($alreadyCredited) {
                        continue;
                    }

                    // Increment investment's total earned interest
                    $invest->increment('intrest_earn', $dailyInterest);

                    // Create daily record
                    IntrestEarn::create([
                        'user_id'       => $invest->user_id,
                        'investment_id' => $invest->id,
                        'intrest_earn'  => $dailyInterest,
                        'created_at'    => $date, // set to specific day
                        'updated_at'    => $date,
                    ]);

                    // Update user wallet and create transaction
                    $user = User::find($invest->user_id);
                    if ($user) {
                        $user->increment('wallet', $dailyInterest);

                        Transaction::create([
                            'user_id'    => $user->id,
                            'amount'     => $dailyInterest,
                            'status'     => 'credited',
                            'type'       => 'Intrest',
                            'created_at' => $date,
                            'updated_at' => $date,
                        ]);

                        // Send email for each day's credit (optional—can be heavy for many days)
                        // Mail::to($user->email)->send(new IncomeintrestMail(['amount' => $dailyInterest], $user));
                    }
                }
            }

            DB::commit();
            return response()->json(['status' => 'Success', 'message' => 'Daily interest records updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'Error', 'message' => $e->getMessage()], 500);
        }
    }

}

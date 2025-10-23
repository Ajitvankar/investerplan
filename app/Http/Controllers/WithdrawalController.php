<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\withdrawal;
use App\Http\Requests\StorewithdrawalRequest;
use App\Http\Requests\UpdatewithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\Investment;

class WithdrawalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $user_id = $request->get('user_id');
        $User = User::find($user_id);
        if($User->role=='admin'){
            return withdrawal::with('user')->orderBy('id','desc')->paginate($perPage);
        }else{
            return withdrawal::where('user_id',$user_id)->with('user')->orderBy('id','desc')->paginate($perPage);
        }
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
    public function store(Request $request,$user_id)
    {
        DB::beginTransaction();
        try{
            $data = $request->except('_token');
            $data['user_id'] = Auth::id();
            $data['status'] = 'Pending';
            $withdrawal = withdrawal::create($data);
            
            if($withdrawal){
                Transaction::create(['user_id'=>Auth::id(),'amount'=>$request->amount,'status'=>'pending','type'=>'withrawal']);
                auth()->user()->decrement('wallet', $request->amount);
            }
            DB::commit(); 
        }catch(\Exception $e){
            DB::rollBack(); // ❌ rollback if error happens
        }       

        return redirect('/withdrawal')->with('success', 'Withdrawal request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(withdrawal $withdrawal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(withdrawal $withdrawal)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatewithdrawalRequest $request, withdrawal $withdrawal)
    {
        $data = $request->except('id');
        $withdrawal->where('id',$request->id)->update($data);
        $withdrawal = withdrawal::find($request->id);
        if($withdrawal->investment_id){
            // Transaction
            $Investment = Investment::find($withdrawal->investment_id);
            $Investment->status = 'Withdraw';
            $Investment->update();
            Transaction::create(['user_id'=>Auth::id(),'amount'=>$withdrawal->amount,'status'=>'debited','type'=>'Investment']);
        }
        return redirect('/withdrawal');
    }

    public function withdrawalaction(Request $request, $id)
    {
        DB::beginTransaction();
        try{
            $data = $request->except(['id','_token']);
            $withdrawal = withdrawal::find($request->id);
            $withdrawal->where('id',$request->id)->update($data);
            if($request->status=='Success'){
                // Transaction                
                if(isset($withdrawal->investment_id) && !empty($withdrawal->investment_id)){
                    $Investment = Investment::find($withdrawal->investment_id);
                    $Investment->status = 'Withdraw';
                    $Investment->update();
                }
                Transaction::create(['user_id'=>$withdrawal->user_id,'amount'=>$withdrawal->amount,'status'=>'debited','type'=>'Investment']);
            }else{
                if(!isset($withdrawal->investment_id) && empty($withdrawal->investment_id)){
                    $user = User::find($withdrawal->user_id);
                    $user->increment('wallet', $withdrawal->amount);
                }
            }
        DB::commit(); 
        }catch(\Exception $e){
            DB::rollBack(); // ❌ rollback if error happens
        }        
        return redirect('/withdrawal');
    }

    

    public function investmentWithrawal(Request $request)
    {
        DB::beginTransaction();
        try{
            $data = [];
            $data['user_id'] = Auth::id();
            // $data['investment_id'] = $request->id;
            // $data['status'] = 'Pending';
            // $data['amount'] = $request->amount;
            // $data['network'] = $request->network;
            // $data['wallet_id'] = $request->wallet_id;

            $investment = Investment::find($request->id);
            $investment->amount = 0;
            $investment->status = 'Completed';
            $investment->update();

            Auth::user()->increment('wallet', $request->amount);
            // withdrawal::create($data);
            DB::commit(); 
        }catch(\Exception $e){
            DB::rollBack(); // ❌ rollback if error happens
        }
        return redirect('/investment');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(withdrawal $withdrawal)
    {
        //
    }
}

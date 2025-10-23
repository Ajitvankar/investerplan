<?php

namespace App\Http\Controllers;

use App\Models\LockingPeriod;
use App\Http\Requests\StoreLockingPeriodRequest;
use App\Http\Requests\UpdateLockingPeriodRequest;
use Illuminate\Http\Request;

class LockingPeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $perPage = $request->get('per_page', 10);
        return LockingPeriod::paginate($perPage);
    }

    public function getLockingPeriod()
    {
        $CryptoWallet = LockingPeriod::get();
        return response()->json($CryptoWallet);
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
    public function store(StoreLockingPeriodRequest $request)
    {
        $LockingPeriod = LockingPeriod::create($request->all());
        return response()->json($LockingPeriod);
    }

    /**
     * Display the specified resource.
     */
    public function show(LockingPeriod $lockingPeriod)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LockingPeriod $lockingPeriod)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLockingPeriodRequest $request, LockingPeriod $lockingPeriod)
    {
        $lockingPeriod->update($request->all());
        return response()->json($lockingPeriod);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LockingPeriod $lockingPeriod)
    {
        $lockingPeriod->delete();
        return response()->json(null, 204);
    }
}

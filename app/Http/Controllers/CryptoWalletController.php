<?php

namespace App\Http\Controllers;

use App\Models\CryptoWallet;
use App\Http\Requests\StoreCryptoWalletRequest;
use App\Http\Requests\UpdateCryptoWalletRequest;
use Illuminate\Http\Request;

class CryptoWalletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        return CryptoWallet::paginate($perPage);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function getWalletList()
    {
        $CryptoWallet = CryptoWallet::get();
        return response()->json($CryptoWallet);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCryptoWalletRequest $request)
    {
        $path = $request->file('wallet_qr')->store('wallets', 'public');
        $CryptoWallet = CryptoWallet::create([
            'company_name'   => $request->company_name,
            'coin'           => $request->coin,
            'network'        => $request->network,
            'network_fees'        => $request->network_fees,
            'wallet_address' => $request->wallet_address,
            'wallet_qr'      => "public/storage/" . $path,
        ]);
        // $CryptoWallet = CryptoWallet::create($request->all());
        return response()->json($CryptoWallet);
    }

    /**
     * Display the specified resource.
     */
    public function show(CryptoWallet $cryptoWallet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CryptoWallet $cryptoWallet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCryptoWalletRequest $request, CryptoWallet $cryptoWallet)
    {
        $data = $request->all();

        // Handle wallet_qr file if present
        if ($request->hasFile('wallet_qr')) {
            // Optional: delete old file to avoid junk
            if ($cryptoWallet->wallet_qr && \Storage::disk('public')->exists($cryptoWallet->wallet_qr)) {
                \Storage::disk('public')->delete($cryptoWallet->wallet_qr);
            }

            $path = $request->file('wallet_qr')->store('wallets', 'public');
            $data['wallet_qr'] = "/public/storage/". $path;
        } else {
            // Prevent overriding existing file path with null
            unset($data['wallet_qr']);
        }

        $cryptoWallet->update($data);

        return response()->json($cryptoWallet);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CryptoWallet $cryptoWallet)
    {
        $cryptoWallet->delete();
        return response()->json(null, 204);
    }
}

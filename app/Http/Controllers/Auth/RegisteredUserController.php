<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;


class RegisteredUserController extends Controller
{
    /**
     * Show the registration page.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'username' => base64_encode($request->email),
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        if($request->referral_code){
            $parent_id = base64_decode($request->referral_code) ?? null;
            $isexists = User::find($parent_id);
            if($isexists){
                $user->parent_id = $parent_id;
            }
        }        
        $user->referral_code = base64_encode($user->id);
        $user->update();

        event(new Registered($user));
        
        Mail::to($user->email)->send(new WelcomeMail($user));

        Auth::login($user);

        return to_route('dashboard');
    }
}

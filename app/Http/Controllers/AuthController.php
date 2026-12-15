<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
    public function toLogin(LoginRequest $req)
    {
        $etatLog=$req->validated();
        $throttleKey = Str::lower($etatLog['email']).'|'.$req->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return to_route('login')
                ->withErrors(['email' => "Trop de tentatives. Réessayez dans {$seconds} secondes."])
                ->onlyInput('email');
        }

        if(Auth::attempt($etatLog)){
        RateLimiter::clear($throttleKey);
        session()->regenerate();
        if(Auth::user()->role=="medecin"){
            return redirect()->intended(route('medecin.profile.show'));  
        }
        if(Auth::user()->role=="admin")
            return redirect()->intended(route('dashboard'));  
        }

        
        RateLimiter::hit($throttleKey, 60);

        return to_route('login')
		->withErrors(
		[
            "email"=>'Email ou mot de passe invalide'
        ])
		->onlyInput('email');
    }
    function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }


}

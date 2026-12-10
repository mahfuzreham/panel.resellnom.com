<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CurrencyManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View { return view('auth.login'); }
    public function showRegister(): View { return view('auth.register'); }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email'=>['required','email'],'password'=>['required','string']]);
        $credentials['status'] = 'active';
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email'=>'The supplied credentials are invalid or the account is not active.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'=>['required','string','max:150'],
            'email'=>['required','email','max:255','unique:users,email'],
            'password'=>['required','confirmed','min:12'],
            'country_code'=>['required','string','size:2'],
            'marketing_opt_in'=>['nullable','boolean'],
        ]);
        $user = User::create([
            'name'=>$data['name'],
            'email'=>strtolower($data['email']),
            'password'=>Hash::make($data['password']),
            'role'=>'client',
            'status'=>'active',
            'marketing_opt_in'=>$request->boolean('marketing_opt_in'),
            'marketing_unsubscribe_token'=>\Illuminate\Support\Str::random(48),
            'country_code'=>strtoupper($data['country_code']),
            'currency'=>app(CurrencyManager::class)->forCountry($data['country_code']),
        ]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

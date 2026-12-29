<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);
        } catch (ValidationException) {
            return back()->withErrors([
                'loginError' => 'Missing or invalid login details.',
            ])->onlyInput('email');
        }
        

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(Auth::user()->dashboardRoute());
        }

        return back()->withErrors([
            'loginError' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     */
    
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
 
        $request->session()->invalidate();
 
        $request->session()->regenerateToken();
 
        return redirect('/');
    }

    /**
     * Register new customer
     */

    public function registerView(){
        return view('customer.signup');
    }

    public function registerUser(Request $request){

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255', 'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
            'role' => 'customer',
            'password' => $validated['password'],
            'remember_token' => \Illuminate\Support\Str::random(10),
        ]);

        Customer::create(['id' => $user->id]);

        // Login User
        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password']
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }
        
        abort(500);
    }
    
}
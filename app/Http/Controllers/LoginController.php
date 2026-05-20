<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate
        ([
            'login' => 'required|string',
            'senha' => 'required|string'
        ]);

        $user = User::where('login', $request->login)->first();

        if ($user && $user->senha === $request->senha) 
        {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('carros.index');
        }

        return back()->withErrors(['login' => 'Login ou senha incorretos.']);
    }


    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
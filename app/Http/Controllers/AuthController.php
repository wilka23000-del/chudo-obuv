<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    const DEFAULT_PASSWORD = '123456';

    public function showLogin()
    {
        return view('auth.login');
    }

    private function findUser(string $v): ?User
    {
        return User::where('login', $v)->orWhere('email', $v)->orWhere('phone', $v)->first();
    }

    public function login(Request $r)
    {
        $r->validate(['login' => 'required', 'password' => 'required'], [
            'login.required' => 'Введите логин', 'password.required' => 'Введите пароль',
        ]);
        $u = $this->findUser($r->login);
        if (!$u || !Auth::attempt(['login' => $u->login, 'password' => $r->password])) {
            return back()->withInput($r->only('login'))->withErrors(['login' => 'Неверный логин или пароль']);
        }
        $r->session()->regenerate();
        return redirect()->route('catalog');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('catalog');
    }

}

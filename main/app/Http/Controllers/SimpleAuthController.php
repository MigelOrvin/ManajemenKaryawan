<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuthAdmin;

class SimpleAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $r->validate(['name'=>'required','password'=>'required']);
        $u = AuthAdmin::where('name', $r->name)->first();

        if (!$u || $u->password !== $r->password) {
            return back()->withInput()->with('error','Nama atau Password salah.');
        }

        $r->session()->regenerate();
        session([
            'admin_id'   => $u->id,
            'admin_name' => $u->name,
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $r)
    {
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login')->with('ok','Sampai jumpa 👋');
    }
}

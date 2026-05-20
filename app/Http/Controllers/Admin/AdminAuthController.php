<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.equipment');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $adminPassword = env('ADMIN_PASSWORD', '');

        // hash_equals protege contra timing attacks
        if (empty($adminPassword) || !hash_equals($adminPassword, $request->input('password'))) {
            return back()
                ->withErrors(['password' => 'Senha incorreta.'])
                ->withInput();
        }

        session(['admin_authenticated' => true]);

        return redirect()->intended(route('admin.equipment'));
    }

    public function logout(Request $request)
    {
        session()->forget('admin_authenticated');

        return redirect()->route('catalog');
    }
}

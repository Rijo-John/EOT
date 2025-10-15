<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('welcome');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();
        if (!$user || !$user->password || !Hash::check($request->password, $user->password)) {
            return back()->with('error', __('welcome.errors.invalid_credentials'));
        }

        Session::put('auth_user_id', $user->id);
        Session::put('auth_username', $user->username);
        Session::put('auth_role', $user->role);

        return redirect('/dashboard');
    }

    public function logout()
    {
        Session::forget(['auth_user_id', 'auth_username', 'auth_role']);
        return redirect('/');
    }
}




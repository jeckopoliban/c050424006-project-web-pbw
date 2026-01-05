<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('EMAIL', $request->input('email'))->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan'])->withInput();
        }

        $plain = $request->input('password');
        $hashed = (string)$user->PASSSWORD;

        $valid = false;
        if ($hashed) {
            // If stored password looks like a bcrypt hash, use Hash::check.
            // Otherwise, fall back to plain text comparison to support legacy data.
            $looksBcrypt = is_string($hashed)
                && strlen($hashed) === 60
                && preg_match('/^\$2[aby]\$/', $hashed) === 1;

            if ($looksBcrypt) {
                $valid = Hash::check($plain, $hashed);
            } else {
                $valid = $plain === $hashed;
            }
        }

        if (!$valid) {
            return back()->withErrors(['password' => 'Password salah'])->withInput();
        }

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}

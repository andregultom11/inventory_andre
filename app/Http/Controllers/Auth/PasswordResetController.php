<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    // Tampilkan form lupa password
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Proses request reset password
    public function sendResetLink(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email'
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan dalam sistem.')->withInput();
        }

        // Periksa role user (hanya admin dan super_admin)
        if (!in_array($user->role, ['admin', 'super_admin'])) {
            return back()->with('error', 'Hanya admin dan super admin yang dapat mereset password.')->withInput();
        }

        // Generate token
        $token = Str::random(60);
        $user->reset_token = $token;
        $user->reset_token_expires = Carbon::now()->addHours(1);
        $user->save();

        // Redirect langsung ke form reset password
        return redirect()->route('password.reset', $token)->with('success', 'Silakan reset password Anda.');
    }

    // Tampilkan form reset password
    public function showResetForm($token)
    {
        // Cari user berdasarkan token
        $user = User::where('reset_token', $token)
                    ->where('reset_token_expires', '>', Carbon::now())
                    ->first();

        if (!$user) {
            return redirect()->route('password.request')->with('error', 'Token tidak valid atau telah kedaluwarsa.');
        }

        return view('auth.reset-password', compact('token'));
    }

    // Proses reset password
    public function resetPassword(Request $request)
    {
        // Validasi input
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        // Cari user berdasarkan token
        $user = User::where('reset_token', $request->token)
                    ->where('reset_token_expires', '>', Carbon::now())
                    ->first();

        if (!$user) {
            return redirect()->route('password.request')->with('error', 'Token tidak valid atau telah kedaluwarsa.');
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->reset_token = null;
        $user->reset_token_expires = null;
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}
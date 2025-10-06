<?php
// app/Http/Controllers/Auth/ForgotPasswordController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetMail;

class ForgotPasswordController extends Controller
{
    /**
     * Menampilkan form lupa password
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Mengirim link reset password via email
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Cek apakah email ada di database
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem.']);
        }

        // Generate token reset password
        $token = Str::random(60);
        
        // Simpan token ke database
        $user->update([
            'reset_password_token' => $token,
            'reset_password_expires' => now()->addHours(1) // Token berlaku 1 jam
        ]);

        // Kirim email reset password
        try {
            Mail::to($user->email)->send(new PasswordResetMail($user, $token));
            
            return back()->with('status', 'Link reset password telah dikirim ke email Anda!');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Silakan coba lagi.']);
        }
    }

    /**
     * Menampilkan form reset password dengan token
     */
    public function showResetForm(Request $request, $token = null)
    {
        // Validasi token
        $user = User::where('reset_password_token', $token)
                    ->where('reset_password_expires', '>', now())
                    ->first();

        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['token' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $user->email]
        );
    }

    /**
     * Proses reset password
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Cek token dan email
        $user = User::where('email', $request->email)
                    ->where('reset_password_token', $request->token)
                    ->where('reset_password_expires', '>', now())
                    ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Token tidak valid atau sudah kedaluwarsa.']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
            'reset_password_token' => null,
            'reset_password_expires' => null
        ]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }
}
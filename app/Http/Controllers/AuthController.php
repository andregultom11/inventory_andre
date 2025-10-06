<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Carbon;

class AuthController extends Controller
{
    // Menampilkan form lupa password
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Mengirim email reset password
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan']);
        }
        
        // Generate token
        $token = Str::random(64);
        
        // Simpan token ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now()
            ]
        );
        
        // Kirim email
        Mail::to($request->email)->send(new ResetPassword($token));
        
        return back()->with('status', 'Link reset password telah dikirim ke email Anda!');
    }

    // Menampilkan form reset password
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Reset password
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);
        
        // Cek token
        $tokenData = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();
            
        if (!$tokenData) {
            return back()->withErrors(['email' => 'Token tidak valid']);
        }
        
        // Update password
        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);
        
        // Hapus token
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();
        
        return redirect('/login')->with('status', 'Password berhasil direset!');
    }
}
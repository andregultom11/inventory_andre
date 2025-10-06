<?php
// app/Http/Controllers/UserManagementController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    /**
     * Menampilkan list users berdasarkan role
     */
    public function index()
    {
        // Authorization manual
        if (!in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            abort(403, 'Akses ditolak. Hanya admin dan super admin yang dapat mengakses.');
        }

        // ✅ PERBAIKAN: Super Admin bisa lihat SEMUA user termasuk dirinya sendiri
        if (Auth::user()->role === 'admin') {
            $users = User::where('id', Auth::id())->get(); // Admin hanya lihat diri sendiri
        } else {
            $users = User::all(); // Super Admin lihat semua user termasuk diri sendiri
        }
        
        return view('admin.user-management.index', compact('users'));
    }

    /**
     * Menampilkan form reset password untuk user tertentu
     */
    public function showResetForm($id)
    {
        // Authorization manual
        if (!in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            abort(403, 'Akses ditolak. Hanya admin dan super admin yang dapat mengakses.');
        }

        $user = User::findOrFail($id);
        
        // Cek akses: Admin hanya bisa reset password sendiri
        if (Auth::user()->role === 'admin' && $user->id !== Auth::id()) {
            abort(403, 'Akses ditolak. Admin hanya dapat mereset password sendiri.');
        }

        return view('admin.user-management.reset-password', compact('user'));
    }

    /**
     * Proses reset password user
     */
    public function resetPassword(Request $request, $id)
    {
        // Authorization manual
        if (!in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            abort(403, 'Akses ditolak. Hanya admin dan super admin yang dapat mengakses.');
        }

        $user = User::findOrFail($id);
        
        // Cek akses: Admin hanya bisa reset password sendiri
        if (Auth::user()->role === 'admin' && $user->id !== Auth::id()) {
            abort(403, 'Akses ditolak. Admin hanya dapat mereset password sendiri.');
        }

        // Validasi input
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        // Update password user
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('admin.user-management.index')
            ->with('success', 'Password untuk ' . $user->name . ' berhasil direset!');
    }
}
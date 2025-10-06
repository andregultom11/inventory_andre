<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check jika user tidak login menggunakan Auth facade
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Debugging: Check jika user ada dan punya role
        if (!$user) {
            abort(403, 'User tidak ditemukan.');
        }

        // Check jika kolom role ada di user object
        if (!property_exists($user, 'role')) {
            abort(403, 'User tidak memiliki properti role.');
        }

        // Check jika role null atau empty
        if (empty($user->role)) {
            abort(403, 'User tidak memiliki role yang ditentukan.');
        }

        // PERBAIKAN: Logic untuk multiple roles dengan prioritas
        $hasAccess = false;
        
        foreach ($roles as $role) {
            if ($role === 'super_admin' && $user->role === 'super_admin') {
                $hasAccess = true;
                break;
            }
            
            if ($role === 'admin' && ($user->role === 'admin' || $user->role === 'super_admin')) {
                $hasAccess = true;
                break;
            }
            
            if ($user->role === $role) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            $rolesString = implode(', ', $roles);
            abort(403, "Akses ditolak. Hanya role {$rolesString} yang dapat mengakses. Role Anda: {$user->role}");
        }

        return $next($request);
    }
}
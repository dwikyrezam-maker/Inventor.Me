<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // debug log (sementara): akan muncul di storage/logs/laravel.log
        Log::info('[RoleMiddleware] auth_check=' . (Auth::check() ? 'yes' : 'no'));

        if (! Auth::check()) {
            // user belum login — redirect ke login
            return redirect()->route('login');
        }

        $user = Auth::user();

        // debug: tulis role user di log (hapus setelah selesai debugging)
        Log::info('[RoleMiddleware] user_id=' . $user->id . ' role=' . ($user->role ?? 'NULL') . ' required=' . json_encode($roles));

        // jika role null atau tidak cocok -> abort 403
        if (empty($user->role) || ! in_array($user->role, $roles)) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản của bạn hiện đang bị tạm khóa.',
            ]);
        }

        if (! in_array($user->role, $roles, true)) {
            return redirect()->route('dashboard')->with('error', 'Bạn không có quyền truy cập khu vực này.');
        }

        return $next($request);
    }
}
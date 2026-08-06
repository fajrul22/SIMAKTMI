<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScannerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return redirect()->route('login')->with('error', 'Akses ditolak. Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        // Admin has access
        if ($user->isAdmin()) {
            return $next($request);
        }

        // If user is Foodcourt staff trying to access Security Gate Scanner
        if ($user->isFoodcourt()) {
            return redirect()->route('foodcourt.dashboard')->with('info', 'Anda telah diarahkan ke Dashboard Kantin.');
        }

        if (!$user->isScanner()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return redirect()->route('login')->with('error', 'Akses ditolak. Login sebagai Scanner Gate terlebih dahulu.');
        }

        return $next($request);
    }
}

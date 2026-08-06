<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByGuard(Auth::user()->guard);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required',
            'password' => 'required',
        ]);

        $loginInput = trim($request->login_id);

        $user = \App\Models\User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->orWhere('name', 'like', $loginInput . '%')
            ->orWhereHas('employee', function($q) use ($loginInput) {
                $q->where('nrp', $loginInput);
            })
            ->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            if (!$user->is_active) {
                return back()->withErrors(['login_id' => 'Akun Anda dinonaktifkan. Hubungi administrator.']);
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            // Log audit
            AuditLog::create([
                'user_id'    => $user->id,
                'action'     => 'login',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $this->redirectByGuard($user->guard);
        }

        return back()->withErrors(['login_id' => 'Email/Nama atau password salah.'])->onlyInput('login_id');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            AuditLog::create([
                'user_id'    => $user->id,
                'action'     => 'logout',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByGuard(string $guard): \Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isFoodcourt()) {
            return redirect()->route('foodcourt.dashboard');
        }
        if ($user->isScanner()) {
            return redirect()->route('scanner.dashboard');
        }
        if ($user->isEmployee()) {
            return redirect()->route('employee.dashboard');
        }

        return redirect()->route('admin.dashboard');
    }
}

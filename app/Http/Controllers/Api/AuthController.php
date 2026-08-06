<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required',
            'password' => 'required',
        ]);

        $loginInput = trim($request->login_id);

        $user = User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->orWhere('name', 'like', $loginInput . '%')
            ->orWhereHas('employee', function($q) use ($loginInput) {
                $q->where('nrp', $loginInput);
            })
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email/Nama atau password salah.'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun dinonaktifkan.'
            ], 401);
        }

        // Return employee data if available
        $employee = $user->employee()->with('department', 'position', 'site')->first();

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role?->name,
                ],
                'employee' => $employee
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil logout'
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee()->with('department', 'position', 'site')->first();

        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => $user,
                'employee' => $employee
            ]
        ]);
    }
}

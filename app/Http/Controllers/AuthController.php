<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'token' => $token
        ]);
    }

    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ]);
    }

    // 👤 LIHAT USER LOGIN
    public function me()
    {
        return response()->json(auth()->user());
    }

    // ✏️ EDIT USER LOGIN
    public function update(Request $request)
    {
        $user = auth()->user();

        $user->update([
            'name' => $request->name ?? $user->name,
            'email' => $request->email ?? $user->email,
            'password' => $request->password
                ? Hash::make($request->password)
                : $user->password,
        ]);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ]);
    }

    // 🗑️ DELETE USER LOGIN
    public function delete()
    {
        $user = auth()->user();
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    // 👥 LIST ALL USERS
    public function index()
    {
        return response()->json([
            'users' => User::all()
        ]);
    }
}
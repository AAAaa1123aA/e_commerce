<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Login;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|confirmed'
        ]);

        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => bcrypt($fields['password'])
        ]);

        event(new \Illuminate\Auth\Events\Registered($user));

        $token = $user->createToken('myapptoken')->plainTextToken;
        $user->assignRole('user');

        return response(['user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        if (!Auth::attempt($fields)) {
            return response(['message' => __('messages.invalid_credentials')], 401);
        }

        $user = Auth::user();

        $token = $user->createToken('myapptoken')->plainTextToken;

        event(new \Illuminate\Auth\Events\Login('sanctum', $user, false));

        return response(['user' => $user, 'token' => $token], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response([
            'message' => __('messages.logged_out')
        ], 200);
    }
}

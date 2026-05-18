<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validation = $request->validate([
            'name' => 'required | string | max:110',
            'email' => 'required | email',
            'password' => 'required | min:7',
        ]);

        $check = User::where('email', $validation['email'])->first();

        if ($check) {
            return response()->json(['message' => 'Email Has Been Taken!']);
        }

        try {
            $user = User::create($validation);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json(['message' => 'User created successfully.', 'token' => $token], 201);
        } catch (\Exception $error) {
            return response()->json(['message' => $error]);
        }
    }

    public function login(Request $request)
    {
        $validation = $request->validate([
            'email' => 'required | email',
            'password' => 'required',
        ]);

        $user = User::where('email', $validation['email'])->first();

        try {
            if (!$user) {
                return response()->json(['message' => 'User Not Found!'], 404);
            }

            if (!Auth::attempt($validation)) {
                throw ValidationException::withMessages([
                    'message' => 'Wrong Informations',
                ]);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json(['message' => 'Logged In Successfully.', 'token' => $token], 200);
        } catch (\Exception $error) {
            return response()->json(['message' => $error]);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->tokens()->delete();

            return response()->json(['message' => 'Logged out Successfully.'], 201);
        } catch (\Exception $error) {
            return response()->json(['message' => $error]);
        }
    }
}

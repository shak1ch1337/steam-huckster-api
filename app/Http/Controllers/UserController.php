<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function myInfo(Request $request)
    {
        return $request->user();
    }


    public function signin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6",
            "repeat_password" => "required|min:6",
            "is_admin" => "integer"
        ]);

        if ($request->repeat_password !== $request->password)
        {
            return response()->json([
                "Error" => "The passwords don't match"
            ], 422);
        }

        if ($validator->fails())
        {
            return response()->json([
                "Error" => $validator->errors(),    // Потом закрыть неизвестной ошибкой
            ], 422);
        }

        $user = User::create([
            "password" => Hash::make($request->password)
        ] + $validator->validate());

        return response()->json([
            "status" => true,
            "message" => "User was be make",
            "data" => $user
        ], 200);
    }

    public function login(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        $user = User::where("email", $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password))
        {
            return response()->json([
                "Error" => "Password or Email incorrect"
            ], 422);
        }

        $token = $user->createToken($request->password)->plainTextToken;

        return response()->json([
            "token" => $token,
            "message" => "Token create"
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            "status" => true,
            "message" => "Successfully logged out"
        ], 200);
    }
}

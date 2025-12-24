<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->is_admin == 1)
        {
            return User::all();
        }
        else
        {
            return response()->json([
                "status" => false,
                "message" => "You must be admin"
            ], 403);
        }
    }

    public function show(User $user)
    {
        return User::find($user);
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is_admin == 1)
        {
            $user->delete();
            return response()->json([
                "status" => true,
                "message" => "Deleted user"
            ], 200);
        }
        else
        {
            return response()->json([
                "status" => false,
                "message" => "You must be admin"
            ], 403);
        }
    }
}

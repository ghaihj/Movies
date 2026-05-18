<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserContorller extends Controller
{
    public function index()
    {
        $users = User::all();

        return UserResource::collection($users);
    }

    public function show(int $user_id)
    {
        if (!User::where('id', $user_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'User Not Found!'], 404);
        }

        $user = User::where('id', $user_id)->first();

        return new UserResource($user);
    }

    public function update_user(Request $request, int $user_id)
    {
        if (!User::where('id', $user_id)->first()) {
            return response()->json(['status' => 404, 'message' => 'User Not Found!'], 404);
        }

        $user = User::where('id', $user_id)->first();

        try {
            DB::beginTransaction();

            $validate = $request->validate([
                'role' => 'required | string',
            ]);

            $user->update($validate);

            DB::commit();

            return response()->json(['status' => 200, 'message' => 'User now is ' . $user->role], 200);
        } catch (\Exception $error) {
            return response()->json(['message' => $error->getMessage()]);
        }
    }
}

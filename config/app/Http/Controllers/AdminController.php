<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // Return the primary admin user (first user for now)
    public function profile()
    {
        return User::query()->orderBy('id')->firstOrFail();
    }

    // Update admin profile
    public function update(Request $request)
    {
        $user = User::query()->orderBy('id')->firstOrFail();
        // Build validation rules. Only validate password if present.
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ];
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }
        $data = $request->validate($rules);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        $user->save();
        return response()->json(['message' => 'Profile updated', 'user' => $user]);
    }
}

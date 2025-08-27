<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();


        if ($request->username) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }

        if ($request->email) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        if ($request->role) {
            $query->where('role', 'like', '%' . $request->role . '%');
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unathorized'], 403);
        }
        try {
            $validated = $request->validate([
                'username' => 'required|string|unique:users,username,',
                'email' => 'required|string|unique:users,email,',
                'password' => 'required|string|min:6',
                'role' => 'in:user,admin',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $e->errors(),
            ], 422);
        }
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role']
        ]);
        return response()->json([
            'message' => 'tài khoản được tạo thành công',
            'user' => $user
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $account = User::findOrFail($id);

        $validated = $request->validate([
            'username' => 'sometimes|required|string',
            'email' => 'sometimes|required|string',
            'password' => 'sometimes|required|string',
            'role' => 'nullable|in:user,admin',
        ]);

        $account->update($validated);

        return $account;
    }

    public function destroy($id)
    {
        $account = User::findOrFail($id);

        $account->delete();

        return response()->json(['message' => 'Xóa user thành công']);
    }
}

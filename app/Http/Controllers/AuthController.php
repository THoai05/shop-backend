<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Symfony\Contracts\Service\Attribute\Required;

class AuthController extends Controller
{
    //user dang ky
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'username' => 'required|string|unique:users,username',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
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
            'role' => 'user'
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Người dùng đăng ký thành công',
            'user' => $user,
            'token' => $token
        ], 201);
    }

    //admin dang ky
    public function adminRegister(Request $request)
    {
        //chi admin duoc tao user
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unathorized'], 403);
        }
        try {
            $validated = $request->validate([
                'username' => 'required|string|unique:users,username',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
                'role' => 'required|in:admin,user'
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

    //đăng nhập
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $validated['username'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Sai tên đăng nhập hoặc mật khẩu'], 401);
        }

        //xóa token cũ ( nếu muốn tránh login trùng)
        $user->tokens()->delete();

        //tao token moi
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login thành công',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    //logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logout thành công'
        ], 200);
    }
}

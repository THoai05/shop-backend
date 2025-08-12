<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    //

    public function index()
    {
        $accounts = Account::all();
        return response()->json($accounts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_type' => 'required|string',
            'rank' => 'nullable|string',
            'skin' => 'nullable|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'in:available,sold',
        ]);

        $account = Account::create($validated);

        return response()->json($account, 201);
    }

    public function show($id)
    {
        $account = Account::find($id);
        if (!$account) {
            return response()->json(['message' => 'Không tìm thấy tài khoản'], 404);
        }
        return response()->json($account);
    }

    public function update(Request $request, $id)
    {
        $account = Account::find($id);
        if (!$account) {
            return response()->json(['message' => 'Không tìm thấy tài khoản'], 404);
        }

        $validated = $request->validate([
            'game_type' => 'sometimes|required|string',
            'rank' => 'nullable|string',
            'skin' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
            'description' => 'nullable|string',
            'status' => 'nullable|in:available,sold',
        ]);

        $account->update($validated);

        return response()->json($account);
    }

    public function destroy($id)
    {
        $account = Account::find($id);
        if (!$account) {
            return response()->json(['message' => 'Không tìm thấy tài khoản'], 404);
        }

        $account->delete();

        return response()->json(['message' => 'Xóa tài khoản thành công']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AccountController extends Controller
{
    //
    public function index()
    {
        try {
            $accounts = Account::with(['game', 'attributes', 'images'])->get();
            return response()->json($accounts);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|integer|exists:games,id',
            'username' => 'required|string',
            'password' => 'required|string',
            'register_type' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'in:available,sold',
        ]);

        return Account::create($validated);
    }

    public function show($id)
    {
        return Account::findorFail($id);
    }

    public function update(Request $request, $id)
    {
        $account = Account::findOrFail($id);

        $validated = $request->validate([
            'game_type' => 'sometimes|required|string',
            'rank' => 'nullable|string',
            'skin' => 'nullable|string',
            'price' => 'sometimes|required|numeric',
            'description' => 'nullable|string',
            'status' => 'nullable|in:available,sold',
        ]);

        $account->update($validated);

        return $account;
    }

    public function destroy($id)
    {
        $account = Account::findOrFail($id);

        $account->delete();

        return response()->json(['message' => 'Xóa tài khoản thành công']);
    }
}

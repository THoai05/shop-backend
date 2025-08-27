<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminAccountController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Account::query();

        if ($request->username) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }
        if ($request->register_type) {
            $query->where('register_type', 'like', '%' . $request->register_type . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        if ($request->price_min && $request->price_max) {
            $query->whereBetween('price', [$request->price_min, $request->price_max]);
        }

        return $query->get();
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
            'game_id' => 'sometimes|required|integer|exists:games,id',
            'username' => 'sometimes|required|string',
            'password' => 'sometimes|required|string',
            'register_type' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric',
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

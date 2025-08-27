<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Account;

class ClientAccountController extends Controller
{
    //
    public function index(Request $request)
    {
        $accounts = Account::with(['images', 'attributes', 'game'])->get();
        return response()->json($accounts);
    }
}

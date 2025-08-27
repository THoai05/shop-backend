<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;

class ClientGameController extends Controller
{
    //
    public function index(Request $request)
    {
        //
        $query = Game::query();

        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->slug) {
            $query->where('slug', 'like', '%' . $request->slug . '%');
        }


        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        return $query->get();
    }
}

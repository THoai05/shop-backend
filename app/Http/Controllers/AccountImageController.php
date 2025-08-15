<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountImage;
use Illuminate\Http\Request;

class AccountImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return AccountImage::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'account_id' => 'required|integer|axists:accounts,id',
            'image_path' => 'required|string|unique:account_images,image_path',
            'caption' => 'nullable|string'
        ]);

        return AccountImage::create($validated);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $attribute = AccountImage::findOrFail($id);
        $attribute->delete();

        return response()->json(['message' => 'Attribute deleted']);
    }
}

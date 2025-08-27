<?php

namespace App\Http\Controllers;

use App\Http\Resources\AccountResource;
use App\Models\Account;
use App\Models\AccountImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccountImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return AccountResource::collection(
            Account::with(['images', 'attributes', 'game'])->get()
        );
    }

    public function show($id)
    {
        return new AccountResource(
            Account::with(['images', 'attributes', 'game'])->findOrFail($id)
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|integer|exists:accounts,id',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'caption' => 'nullable|string',
        ]);

        // Lưu file vào storage/app/public/accounts
        $path = $request->file('image')->store('accounts', 'public');

        $image = AccountImage::create([
            'account_id' => $validated['account_id'],
            'image_path' => $path, // chỉ lưu đường dẫn
            'caption' => $validated['caption'] ?? null,
        ]);

        $image->image_path = Storage::url($image->image_path);

        return response()->json($image);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
        $image = AccountImage::findOrFail($id);

        // Nếu muốn xóa luôn file khỏi storage:
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json(['message' => 'Image deleted']);
    }
}

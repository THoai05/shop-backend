<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'game_id'    => $this->game_id,
            'username'   => $this->username,
            'price'      => $this->price,
            'status'     => $this->status,
            'created_at' => $this->created_at,

            'images' => $this->images->map(function ($img) {
                return [
                    'id'         => $img->id,
                    'caption'    => $img->caption,
                    'image_path' => Storage::url($img->image_path), // ✅ convert URL public
                ];
            }),

            'attributes' => $this->attributes->map(function ($attr) {
                return [
                    'id'             => $attr->id,
                    'attribute_name' => $attr->attribute_name,
                    'value'          => $attr->value,
                ];
            }),

            'game' => [
                'name' => $this->game->name,
            ],
        ];
    }
}

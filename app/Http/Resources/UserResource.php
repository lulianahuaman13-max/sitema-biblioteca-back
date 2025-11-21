<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'role_id' => $this->role_id,
            'state' => $this->state,
            'name' => $this->name,
            'user' => $this->user,
            'role' => [
                'id' => $this->role->id,
                'name' => $this->role->name,
            ],
            'created_at' => $this->created_at,
        ];
    }
}

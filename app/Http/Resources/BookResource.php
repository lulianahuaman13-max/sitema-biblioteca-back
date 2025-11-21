<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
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
            'state' => $this->state,
            'name' => $this->name,
            'quantity' => $this->quantity,
            'year_publication' => $this->year_publication,
            'page_number' => $this->page_number,
            'description' => $this->description,
            'image' => $this->image,
            'matter' => [
                'id' => $this->matter->id,
                'name' => $this->matter->name,
            ],
            'author' => [
                'id' => $this->author->id,
                'name' => $this->author->name,
            ],
            'editorial' => [
                'id' => $this->editorial->id,
                'name' => $this->editorial->name,
            ],
        ];
    }
}

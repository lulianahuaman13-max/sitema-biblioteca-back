<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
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
            'dni' => $this->dni,
            'name' => $this->name,
            'last_name' => $this->last_name,
            'address' => $this->address,
            'email' => $this->email,
            'phone' => $this->phone,
            'type_student' => [
                'id' => $this->typeStudent->id,
                'name' => $this->typeStudent->name,
            ],
            'degree' => [
                'id' => $this->degree->id,
                'name' => $this->degree->name,
                'abbreviation' => $this->degree->abbreviation,
            ],
            'section' => [
                'id' => $this->section->id,
                'name' => $this->section->name,
            ],
        ];
    }
}

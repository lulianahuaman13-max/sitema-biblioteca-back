<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LoanReportResource extends JsonResource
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
            'loan_date' => $this->loan_date,
            'return_date' => $this->return_date,
            'quantity' => $this->quantity,
            'observation' => $this->observation,
            'created_at' => $this->created_at,
            'book' => [
                'id' => $this->book->id,
                'name' => $this->book->name,
            ],
            'student' => [
                'id' => $this->student->id,
                'dni' => $this->student->dni,
                'name' => $this->student->name,
                'last_name' => $this->student->last_name,
            ],
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
        ];
    }
}

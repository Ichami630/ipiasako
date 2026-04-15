<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'regno' => $this->regno,
            'surname' => $this->surname,
            'othernames' => $this->othernames,
            'gender' => $this->gender,
            'class' => $this->StudentClass->name,
            'class_id' => $this->StudentClass->id,
            'status' => $this->StudentStatus->name,
            'status_id' => $this->StudentStatus->id,
        ];
    }
}

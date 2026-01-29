<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Employee extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'full_address' => $this->full_address,
            'job_title' => $this->job_title,
            'date_hired' => $this->date_hired,
            'is_active' => $this->is_active,
            'employment_type' =>  ucfirst(strtolower($this->employment_type)),
            'work_location_id' => $this->work_location_id,
            'payment_method_id' => $this->payment_method_id,
            'location' => $this->location,
            'payment_method' => $this->payment_method,
            'rate' => $this->rate,
            'rate_type' => $this->rate_type,
            'created_at' => $this->created_at->format('d/m/Y'),
            'updated_at' => $this->updated_at->format('d/m/Y')
        ];
    }
}

<?php

namespace App\Http\Resources;

use App\Services\TicketService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'status'=>TicketService::statusName($this->status),
            'manager_worked_at'=>Carbon::parse($this->manager_worked_at)->format('d.m.Y H:i'),
            'created_at'=>$this->created_at,
            'customer_name'=>$this->customer?->name,
            'customer_phone'=>$this->customer?->phone,
            'customer_email'=>$this->customer?->email,
        ];
    }
}

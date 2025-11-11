<?php

namespace App\Services;

use App\Http\Requests\TicketCreateRequest;
use App\Models\Customer;
use App\Models\Ticket;
use Carbon\Carbon;

class TicketService
{
    CONST STATUS_NEW = 0;
    CONST STATUS_IN_PROGRESS = 1;
    CONST STATUS_CLOSED = 2;

    public static function statusName($status)
    {
        return match ($status) {
            self::STATUS_NEW => 'New',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_CLOSED => 'Closed',
            default => 'Unknown',
        };
    }

    public static function statusList()
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_CLOSED => 'Closed',
        ];
    }

    public static function create(TicketCreateRequest $request): bool|string
    {
        $data = $request->validated();
        $customer = CustomerService::getCustomer($data['email'], $data['phone']);
        if ($customer) {
            $lastTicket = Ticket::where('customer_id', $customer->id)->orderBy('created_at', 'desc')->first();
            if ($lastTicket && $lastTicket->created_at > Carbon::now()->subDay()) {
                return 'Error. Ticket already exists on current day.';
            }
        }
        if (!$customer) {
            $customer = CustomerService::create($data['name'], $data['email'], $data['phone']);
        }
        $ticket = new Ticket();
        $ticket->customer_id = $customer->id;
        $ticket->title = $data['title'];
        $ticket->description = $data['description'];
        $ticket->manager_worked_at = Carbon::now();
        $ticket->status = self::STATUS_NEW;
        $res = $ticket->save();
        if (!$res) {
            return false;
        }
        if ($request->hasFile('attachments')) {
            $ticket->addMedia($request->file('attachments'))->toMediaCollection('tickets');
        }
        return true;
    }


}

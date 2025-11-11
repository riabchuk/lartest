<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketCreateRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketService;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function create(TicketCreateRequest $request)
    {
        $result = TicketService::create($request);
        if ($result === true) {
            return response()->json([
                'success' => true,
                'message' => 'Ticket Created Successfully'
            ]);
        } elseif ($result === false) {
            return response()->json([
                'success' => false,
                'error' => [
                    'message' => 'Ticket Create Failed'
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error' => [
                    'message' => $result
                ]
            ]);
        }
    }

    public function statistics($period)
    {
        if ($period == 'today') {
            return TicketResource::collection(Ticket::today()->get());
        } elseif ($period == 'week') {
            return TicketResource::collection(Ticket::week()->get());
        } elseif ($period == 'month') {
            return TicketResource::collection(Ticket::month()->get());
        }
        return null;
    }
}

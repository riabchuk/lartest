<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketUpdateRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Carbon\Carbon;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tickets.index',[
            'tickets' => Ticket::all()
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $ticket = Ticket::find($id);
        return view('tickets.show',[
            'ticket' => $ticket,
            'files' => $ticket->getMedia('customer')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $ticket = Ticket::find($id);
        return view('tickets.edit',[
            'ticket' => $ticket,
            'files' => $ticket->getMedia('customer'),
            'statusList' => TicketService::statusList()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TicketUpdateRequest $request, $id)
    {
        $ticket = Ticket::find($id);
        $ticket->status = $request->status;
        $ticket->manager_worked_at = Carbon::now();
        $ticket->save();
        return redirect()->route('tickets.show',$ticket->id);
    }

}

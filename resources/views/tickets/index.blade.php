@php
    use App\Services\TicketService;
    use Carbon\Carbon;
@endphp
@extends('layouts.app')
@section('content')
    <div>
        <table class="table">
            <thead>
                <th>Title</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Manager Answer</th>
                <th>Action</th>
            </thead>
            <tbody>
            @foreach($tickets as $ticket)
                <tr>
                    <td>
                        {{$ticket->title}}
                    </td>
                    <td>
                        <div>{{$ticket->customer?->name}}</div>
                        <span class="small">{{$ticket->customer?->email}}</span>
                        <span class="small">{{$ticket->customer?->phone}}</span>
                    </td>
                    <td>
                        {{TicketService::statusName($ticket->status)}}
                    </td>
                    <td>
                        {{Carbon::parse($ticket->manager_worked_at)->format('d.m.Y H:i')}}
                    </td>
                    <td>
                        <span class="btn btn-primary">
                            Show
                        </span>
                        <span class="btn btn-success">
                            Edit
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection

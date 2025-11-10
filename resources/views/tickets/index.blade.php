@php
    use App\Services\TicketService;
    use Carbon\Carbon;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tickets') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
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
                            <a href="{{route('tickets.show',['id'=>$ticket->id])}}">Show</a>
                        </span>
                        <span class="btn btn-success">
                            <a href="{{route('tickets.edit',['id'=>$ticket->id])}}">Edit</a>
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

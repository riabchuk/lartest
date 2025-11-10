@php
    use App\Services\TicketService;
    use Carbon\Carbon;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit ticket') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('tickets.update', $ticket->id) }}" method="post">
                        @csrf
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td class="font-semibold text-xl">Title</td>
                                    <td>{{$ticket->title}}</td>
                                </tr>
                                <tr>
                                    <td class="font-semibold text-xl">Customer</td>
                                    <td>
                                        <div>{{$ticket->customer?->name}}</div>
                                        <span class="small">{{$ticket->customer?->email}}</span>
                                        <span class="small">{{$ticket->customer?->phone}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold text-xl">Description</td>
                                    <td>{{$ticket->description}}</td>
                                </tr>
                                <tr>
                                    <td class="font-semibold text-xl">Status</td>
                                    <td>
                                    <select name="status" class="form-control">
                                        @foreach($statusList as $value => $option)
                                            <option value="{{ $value }}" @selected( $ticket->status == $value) >{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold text-xl">Manager Answer</td>
                                    <td> {{Carbon::parse($ticket->manager_worked_at)->format('d.m.Y H:i')}} </td>
                                </tr>
                                <tr>
                                    <td class="font-semibold text-xl">Attachment</td>
                                    <td>
                                        @foreach($files as $file)
                                            <a href="{{ $file->getUrl() }}" target="_blank">
                                                {{ $file->file_name }}
                                            </a><br>
                                        @endforeach
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

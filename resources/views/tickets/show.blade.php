@extends('layouts.app')

@section('title', 'Ticket Details')
@section('header', 'Ticket: ' . $ticket->ticket_no)

@section('content')
<div class="max-w-6xl mx-auto animate-fade-in">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Ticket Content & History -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Issue Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $ticket->category->name }} Issue</h2>
                        <div class="text-sm text-gray-500 mt-1">Submitted by {{ $ticket->requester->name }} on {{ $ticket->reported_at->format('M d, Y \a\t H:i') }}</div>
                    </div>
                    @php
                        $priorityColors = [
                            'urgent' => 'bg-red-100 text-red-800 border-red-200',
                            'high' => 'bg-orange-100 text-orange-800 border-orange-200',
                            'medium' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                            'low' => 'bg-gray-100 text-gray-800 border-gray-200',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border {{ $priorityColors[$ticket->priority] ?? '' }}">
                        {{ $ticket->priority }}
                    </span>
                </div>
                
                <div class="prose prose-sm max-w-none text-gray-700 bg-gray-50 p-4 rounded-lg border border-gray-100">
                    {!! nl2br(e($ticket->description)) !!}
                </div>

                @if($ticket->resolution)
                <div class="mt-6 border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-2 flex items-center gap-2">
                        <svg class="h-4 w-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Resolution Summary
                    </h3>
                    <div class="text-sm text-gray-700 bg-green-50 p-4 rounded-lg border border-green-100">
                        {!! nl2br(e($ticket->resolution)) !!}
                    </div>
                </div>
                @endif
            </div>

            @if(auth()->id() === $ticket->requester_id && $ticket->status === 'resolved')
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                <h3 class="font-semibold text-emerald-900">Is your issue resolved?</h3>
                <p class="mt-1 text-sm text-emerald-800">Confirm only after checking that the service is working. Confirmation will close this request.</p>
                <form method="POST" action="{{ route('tickets.confirm-resolution', $ticket) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800" onclick="return confirm('Confirm that this issue is resolved and close the request?')">Confirm Resolution &amp; Close Request</button>
                </form>
            </div>
            @endif

            <!-- History Timeline -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Activity Timeline</h3>
                <div class="flow-root">
                    <ul role="list" class="-mb-8">
                        @foreach($ticket->history as $history)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-brand-100 flex items-center justify-center ring-8 ring-white">
                                            <svg class="h-4 w-4 text-brand-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium text-gray-900">{{ $history->user->name ?? 'System' }}</span>
                                                @if($history->action === 'created')
                                                    submitted the ticket.
                                                @elseif($history->from_status !== $history->to_status)
                                                    changed status from <span class="font-medium">{{ ucwords(str_replace('_',' ', $history->from_status)) }}</span> to <span class="font-medium">{{ ucwords(str_replace('_',' ', $history->to_status)) }}</span>.
                                                @else
                                                    updated the ticket.
                                                @endif
                                            </p>
                                            @if($history->notes)
                                                <p class="text-xs text-gray-500 mt-1">{{ $history->notes }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right text-xs whitespace-nowrap text-gray-500">
                                            <time datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->diffForHumans() }}</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>

        <!-- Right Column: Management Panel -->
        <div class="space-y-6">
            
            <!-- Status & Assignment Form -->
            @if(auth()->user()->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician']))
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b border-gray-100 pb-2">Manage Ticket</h3>
                
                <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="space-y-4">
                    @csrf @method('PUT')
                    
                    <div>
                        <label class="label-text">Status</label>
                        <select name="status" class="input-field">
                            @foreach(['open', 'assigned', 'in_progress', 'pending_user', 'resolved', 'closed', 'escalated'] as $s)
                                <option value="{{ $s }}" @selected($ticket->status === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="label-text">Assign To</label>
                        <select name="assigned_to" class="input-field">
                            <option value="">Unassigned</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}" @selected($ticket->assigned_to == $tech->id)>{{ $tech->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="label-text">Root Cause</label>
                        <textarea name="root_cause" rows="2" class="input-field text-sm" placeholder="What caused the issue?">{{ $ticket->root_cause }}</textarea>
                    </div>

                    <div>
                        <label class="label-text">Resolution Notes</label>
                        <textarea name="resolution" rows="3" class="input-field text-sm" placeholder="How was it fixed?">{{ $ticket->resolution }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary">Update Ticket</button>
                </form>
            </div>
            @endif

            <!-- SLA / Meta Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-4">Ticket Details</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd class="font-medium text-gray-900">{{ ucwords(str_replace('_', ' ', $ticket->status)) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Assigned To</dt>
                        <dd class="font-medium text-gray-900">{{ $ticket->assignee->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Reported</dt>
                        <dd class="text-gray-900">{{ $ticket->reported_at->format('M d, Y H:i') }}</dd>
                    </div>
                    @if($ticket->responded_at)
                    <div class="flex justify-between">
                        <dt class="text-gray-500">First Response</dt>
                        <dd class="text-gray-900">{{ $ticket->responded_at->format('M d, Y H:i') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Response Time</dt>
                        <dd class="font-medium text-green-600">{{ $ticket->reported_at->diffForHumans($ticket->responded_at, true) }}</dd>
                    </div>
                    @endif
                    @if($ticket->resolved_at)
                    <div class="flex justify-between border-t border-gray-100 pt-3 mt-1">
                        <dt class="text-gray-500">Resolved At</dt>
                        <dd class="text-gray-900">{{ $ticket->resolved_at->format('M d, Y H:i') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Total Resolution Time</dt>
                        <dd class="font-medium text-green-600">{{ $ticket->reported_at->diffForHumans($ticket->resolved_at, true) }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

        </div>
    </div>
</div>
    <!-- CSAT Rating Section -->
    @if(in_array($ticket->status, ["resolved", "closed"]) && $ticket->requester_id === auth()->id())
    <div class="bg-yellow-50 rounded-xl shadow-sm border border-yellow-200 p-6 print:hidden">
        <h3 class="text-lg font-bold text-yellow-900 mb-2">How was your support experience?</h3>
        
        @if($ticket->satisfaction_rating)
            <div class="flex gap-1 text-2xl">
                @for($i = 1; $i <= 5; $i++)
                    <span class="{{ $i <= $ticket->satisfaction_rating ? "text-yellow-500" : "text-gray-300" }}">★</span>
                @endfor
            </div>
            <p class="text-sm text-yellow-800 mt-2">Thank you for rating us {{ $ticket->satisfaction_rating }}/5!</p>
        @else
            <form method="POST" action="{{ route("tickets.rate", $ticket) }}" class="flex gap-2 items-center">
                @csrf
                <select name="rating" required class="rounded-md border-yellow-300 shadow-sm text-lg text-yellow-600 font-bold px-3 py-2">
                    <option value="">Rate...</option>
                    <option value="5">★★★★★ - Excellent</option>
                    <option value="4">★★★★ - Very Good</option>
                    <option value="3">★★★ - Good</option>
                    <option value="2">★★ - Fair</option>
                    <option value="1">★ - Poor</option>
                </select>
                <button type="submit" class="bg-yellow-500 text-white font-bold px-4 py-2 rounded-lg hover:bg-yellow-600 transition">Submit</button>
            </form>
        @endif
    </div>
    @endif

@endsection

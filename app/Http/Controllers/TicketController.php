<?php
namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Location;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketHistory;
use App\Models\User;
use App\Notifications\NewTicketNotification;
use App\Notifications\TicketWorkflowNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['requester', 'assignee', 'category', 'department', 'location'])
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->priority, fn($q, $v) => $q->where('priority', $v))
            ->when($request->q, function ($q, $value) {
                $value = trim($value);
                $q->where(function ($inner) use ($value) {
                    $inner->where('ticket_no', 'like', '%'.$value.'%')
                        ->orWhere('description', 'like', '%'.$value.'%');
                });
            });

        if (!auth()->user()->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician'])) {
            $query->where('requester_id', auth()->id());
        }

        $tickets = $query->latest()->paginate(15)->withQueryString();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $user = auth()->user();
        $canChooseDepartment = $user->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician']);

        return view('tickets.create', [
            'categories' => TicketCategory::orderBy('name')->get(),
            'departments' => $canChooseDepartment ? Department::orderBy('name')->get() : collect([$user->department])->filter(),
            'selectedDepartment' => $user->department_id,
            'canChooseDepartment' => $canChooseDepartment,
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        // STRICT VALIDATION
        $user = $request->user();
        $canChooseDepartment = $user->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician']);

        $data = $request->validate([
            'ticket_category_id' => ['required', 'exists:ticket_categories,id'],
            'department_id' => [$canChooseDepartment ? 'required' : 'nullable', 'exists:departments,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'description' => ['required', 'string', 'min:15'],         // Requires at least 15 chars
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'impact' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
        ], [
            'department_id.required' => 'You must select your department.',
            'location_id.required' => 'You must select your project site.',
            'description.min' => 'Please write a detailed error description (at least 15 characters).'
        ]);

        // Department is authoritative from the signed-in employee account.
        if (! $canChooseDepartment) {
            if (! $user->department_id) {
                return back()->withInput()->withErrors(['department_id' => 'Your employee profile has no department assigned. Please contact ICT before submitting a request.']);
            }
            $data['department_id'] = $user->department_id;
        }

        $data['ticket_no'] = Ticket::nextNumber();
        $data['requester_id'] = auth()->id();
        $data['reported_at'] = now();
        $data['status'] = 'open';

        $ticket = Ticket::create($data);

        TicketHistory::create([
            'ticket_id' => $ticket->id, 'action' => 'created',
            'to_status' => 'open', 'notes' => 'Ticket submitted by requester.', 'user_id' => auth()->id(),
        ]);

        // Send Email to Admins and Managers (Safely)
        try {
            $managers = User::role(['Admin', 'ICT Manager'])->get();
            Notification::send($managers, new NewTicketNotification($ticket));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Email sending failed: " . $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket submitted successfully. The ICT team has been notified.');
    }

    public function show(Ticket $ticket)
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician']) 
            && $ticket->requester_id !== auth()->id() && $ticket->assigned_to !== auth()->id()) {
            abort(403);
        }

        $ticket->load(['requester', 'assignee', 'category', 'history.user', 'department', 'location']);
        $technicians = User::role(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician'])->orderBy('name')->get();

        return view('tickets.show', compact('ticket', 'technicians'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (!auth()->user()->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician'])) abort(403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['open', 'assigned', 'in_progress', 'pending_user', 'resolved', 'closed', 'escalated'])],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'root_cause' => ['nullable', 'string'],
            'resolution' => ['nullable', 'string'],
        ]);

        $oldStatus = $ticket->status;
        $updates = [];

        if ($data['status'] !== $oldStatus) {
            $updates['status'] = $data['status'];
            if ($data['status'] === 'in_progress' && !$ticket->responded_at) $updates['responded_at'] = now();
            if ($data['status'] === 'resolved' && !$ticket->resolved_at) $updates['resolved_at'] = now();
            if ($data['status'] === 'closed' && !$ticket->closed_at) $updates['closed_at'] = now();
        }

        if ($request->has('assigned_to') && $request->assigned_to != $ticket->assigned_to) {
            $updates['assigned_to'] = $request->assigned_to;
            if ($data['status'] === 'open') $updates['status'] = 'assigned';
        }

        if ($request->filled('root_cause')) $updates['root_cause'] = $data['root_cause'];
        if ($request->filled('resolution')) $updates['resolution'] = $data['resolution'];

        if (!empty($updates)) {
            $oldAssigneeId = $ticket->assigned_to;
            $ticket->update($updates);
            $ticket->refresh();

            TicketHistory::create([
                'ticket_id' => $ticket->id, 'action' => 'updated',
                'from_status' => $oldStatus, 'to_status' => $ticket->status,
                'notes' => 'Ticket updated by ' . auth()->user()->name, 'user_id' => auth()->id(),
            ]);

            // Notify only the newly assigned technician.
            if ($ticket->assigned_to && (string) $ticket->assigned_to !== (string) $oldAssigneeId
                && (int) $ticket->assigned_to !== (int) auth()->id()) {
                $assignee = User::find($ticket->assigned_to);
                if ($assignee) {
                    $assignee->notify(new TicketWorkflowNotification(
                        $ticket, 'New task assigned to you',
                        'You have been assigned help desk request ' . $ticket->ticket_no . '.',
                        'ticket_assigned', auth()->user()->name
                    ));
                }
            }

            // Status updates are delivered only to this ticket's original requester.
            if ($ticket->status !== $oldStatus && $ticket->requester_id
                && (int) $ticket->requester_id !== (int) auth()->id()) {
                $requester = User::find($ticket->requester_id);
                if ($requester) {
                    $requester->notify(new TicketWorkflowNotification(
                        $ticket, 'Your request status was updated',
                        'Your help desk request ' . $ticket->ticket_no . ' changed from '
                            . str_replace('_', ' ', ucfirst($oldStatus)) . ' to '
                            . str_replace('_', ' ', ucfirst($ticket->status)) . '.',
                        'ticket_status', auth()->user()->name
                    ));
                }
            }
        }

        return back()->with('success', 'Ticket updated successfully.');
    }
    
    /** Employee confirms that a resolved request is working and closes it. */
    public function confirmResolution(Ticket $ticket)
    {
        abort_unless((int) $ticket->requester_id === (int) auth()->id(), 403);
        abort_unless($ticket->status === 'resolved', 422, 'Only resolved requests can be confirmed.');

        $ticket->update([
            'status' => 'closed',
            'user_confirmed_at' => now(),
            'closed_at' => now(),
        ]);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'action' => 'employee_confirmed',
            'from_status' => 'resolved',
            'to_status' => 'closed',
            'notes' => 'Employee confirmed that the issue was resolved.',
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Thank you. Your request has been confirmed and closed.');
    }

    public function rate(Request $request, Ticket $ticket)
    {
        if ($ticket->requester_id !== auth()->id()) abort(403);
        $request->validate(["rating" => "required|integer|min:1|max:5"]);
        $ticket->update(["satisfaction_rating" => $request->rating]);
        return back()->with("success", "Thank you for your feedback!");
    }
}
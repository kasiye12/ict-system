<?php
namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\InventoryItem;
use App\Models\Ticket;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WeeklyReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfWeek() 
            : now()->startOfWeek();
            
        $endDate = $startDate->copy()->endOfWeek();

        $activities = Activity::whereBetween('deadline', [$startDate, $endDate])->get();
        $completedActivities = $activities->where('status', 'completed');
        $pendingActivities = $activities->where('status', '!=', 'completed');

        $maintenance = WorkOrder::with('asset')
            ->whereBetween('reported_at', [$startDate, $endDate])
            ->get();

        $tickets = Ticket::whereBetween('reported_at', [$startDate, $endDate])->get();
        $resolvedTickets = $tickets->whereIn('status', ['resolved', 'closed']);
        $pendingTickets = $tickets->whereNotIn('status', ['resolved', 'closed']);

        $lowStock = InventoryItem::whereColumn('qty_on_hand', '<=', 'min_stock')->get();
        $erpIncidents = \App\Models\ErpIncident::whereBetween('reported_at', [$startDate, $endDate])->get();

        // Calculate Totals
        $totalTasks = $activities->count();
        $totalTickets = $tickets->count();
        
        $taskCompletionRate = $totalTasks > 0 ? round(($completedActivities->count() / $totalTasks) * 100) : 0;
        $ticketResolutionRate = $totalTickets > 0 ? round(($resolvedTickets->count() / $totalTickets) * 100) : 0;

        // Pass all variables to the view (including $totalTasks and $totalTickets)
        return view('reports.weekly', compact(
            'startDate', 
            'endDate', 
            'activities',
            'completedActivities',
            'pendingActivities',
            'maintenance',
            'tickets',
            'resolvedTickets',
            'pendingTickets',
            'lowStock',
            'erpIncidents',
            'taskCompletionRate',
            'ticketResolutionRate',
            'totalTasks',
            'totalTickets'
        ));
    }
}

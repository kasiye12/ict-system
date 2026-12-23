<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\InventoryItem;
use App\Models\Location;
use App\Models\Printer;
use App\Models\Ticket;
use App\Models\WorkOrder;
use App\Services\KpiService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $kpi = new KpiService($start, $end);

        // 1. Asset Status
        $assetStatus = [
            'In Service' => Asset::where('status', 'in_service')->count(),
            'Under Maintenance' => Asset::where('status', 'under_maintenance')->count(),
            'Damaged' => Asset::where('status', 'damaged')->count(),
            'Disposed' => Asset::where('status', 'disposed')->count(),
        ];

        // 2. Ticket Status
        $ticketStatus = [
            'Open' => Ticket::where('status', 'open')->count(),
            'In Progress' => Ticket::where('status', 'in_progress')->count(),
            'Resolved' => Ticket::where('status', 'resolved')->count(),
            'Closed' => Ticket::where('status', 'closed')->count(),
        ];

        // 3. Site Distribution
        $sites = Location::withCount('assets')->orderByDesc('assets_count')->take(5)->get();
        $siteLabels = $sites->pluck('name');
        $siteData = $sites->pluck('assets_count');

        // 4. Copy Machines
        $copyMachines = Printer::where('device_type', 'copier')->count();
        $avgRating = Ticket::whereNotNull('satisfaction_rating')->avg('satisfaction_rating') ?? 0;

        // 5. NEW: 6-Month Trend (Tickets vs Resolved)
        $trendMonths = [];
        $trendReceived = [];
        $trendResolved = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $trendMonths[] = $month->format('M');
            
            $trendReceived[] = Ticket::whereYear('reported_at', $month->year)
                ->whereMonth('reported_at', $month->month)->count();
                
            $trendResolved[] = Ticket::whereYear('resolved_at', $month->year)
                ->whereMonth('resolved_at', $month->month)->count();
        }

        return view('dashboard', [
            'totalAssets' => Asset::count(),
            'openTickets' => Ticket::whereIn('status', ['open', 'assigned', 'in_progress'])->count(),
            'lowStockCount' => InventoryItem::whereColumn('qty_on_hand', '<=', 'min_stock')->count(),
            'kpis' => $kpi->summary(),
            'chartAssetStatus' => $assetStatus,
            'chartTicketStatus' => $ticketStatus,
            'siteLabels' => $siteLabels,
            'siteData' => $siteData,
            'copyMachines' => $copyMachines,
            'avgRating' => $avgRating,
            'trendMonths' => $trendMonths,
            'trendReceived' => $trendReceived,
            'trendResolved' => $trendResolved,
        ]);
    }
}

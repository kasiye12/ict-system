<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\InventoryItem;
use App\Models\Location;
use App\Models\Printer;
use App\Models\Ticket;
use App\Models\User;
use App\Services\KpiService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'monthly');
        if (! in_array($period, ['daily', 'weekly', 'monthly', 'yearly'], true)) {
            $period = 'monthly';
        }

        [$start, $end] = match ($period) {
            'daily' => [now()->copy()->startOfDay(), now()->copy()->endOfDay()],
            'weekly' => [now()->copy()->startOfWeek(), now()->copy()->endOfWeek()],
            'yearly' => [now()->copy()->startOfYear(), now()->copy()->endOfYear()],
            default => [now()->copy()->startOfMonth(), now()->copy()->endOfMonth()],
        };

        $user = $request->user();
        $isIctWide = $user->hasAnyRole(['Admin', 'ICT Manager', 'ICT Officer', 'ICT Technician']);
        $departmentId = $isIctWide ? null : $user->department_id;

        abort_if(! $isIctWide && ! $departmentId, 403, 'Your account is not assigned to a department.');

        $scopeTickets = fn ($query) => $query->when($departmentId, fn ($q) => $q->where('department_id', $departmentId));
        $scopeAssets = fn ($query) => $query->when($departmentId, fn ($q) => $q->where('department_id', $departmentId));
        // Inventory items are centrally managed and do not have a department_id column.
        // Only show the company-wide low-stock KPI to ICT-wide roles.
        $scopeInventory = fn ($query) => $query;
        $scopeLocations = fn ($query) => $query->when($departmentId, fn ($q) => $q->whereHas('assets', fn ($a) => $a->where('department_id', $departmentId)));

        $kpi = new KpiService($start, $end, $departmentId);

        $assetStatus = [
            'In Service' => $scopeAssets(Asset::query())->where('status', 'in_service')->count(),
            'Under Maintenance' => $scopeAssets(Asset::query())->where('status', 'under_maintenance')->count(),
            'Damaged' => $scopeAssets(Asset::query())->where('status', 'damaged')->count(),
            'Disposed' => $scopeAssets(Asset::query())->where('status', 'disposed')->count(),
        ];

        $ticketStatus = [
            'Open' => $scopeTickets(Ticket::query())->where('status', 'open')->count(),
            'In Progress' => $scopeTickets(Ticket::query())->where('status', 'in_progress')->count(),
            'Resolved' => $scopeTickets(Ticket::query())->where('status', 'resolved')->count(),
            'Closed' => $scopeTickets(Ticket::query())->where('status', 'closed')->count(),
        ];

        $sites = $scopeLocations(Location::withCount(['assets' => fn ($q) => $q->when($departmentId, fn ($a) => $a->where('department_id', $departmentId))]))
            ->orderByDesc('assets_count')->take(5)->get();

        $trendLabels = [];
        $trendReceived = [];
        $trendResolved = [];
        $steps = $period === 'daily' ? 24 : ($period === 'weekly' ? 7 : ($period === 'yearly' ? 12 : 30));

        for ($i = $steps - 1; $i >= 0; $i--) {
            $point = match ($period) {
                'daily' => now()->copy()->subHours($i),
                'weekly' => now()->copy()->startOfDay()->subDays($i),
                'yearly' => now()->copy()->startOfMonth()->subMonths($i),
                default => now()->copy()->startOfDay()->subDays($i),
            };

            if ($period === 'daily') {
                $from = $point->copy()->startOfHour();
                $to = $point->copy()->endOfHour();
                $trendLabels[] = $point->format('H:00');
            } elseif ($period === 'yearly') {
                $from = $point->copy()->startOfMonth();
                $to = $point->copy()->endOfMonth();
                $trendLabels[] = $point->format('M');
            } else {
                $from = $point->copy()->startOfDay();
                $to = $point->copy()->endOfDay();
                $trendLabels[] = $period === 'weekly' ? $point->format('D') : $point->format('d M');
            }

            $trendReceived[] = $scopeTickets(Ticket::query())->whereBetween('reported_at', [$from, $to])->count();
            $trendResolved[] = $scopeTickets(Ticket::query())->whereBetween('resolved_at', [$from, $to])->count();
        }

        $avgRating = $scopeTickets(Ticket::query())->whereNotNull('satisfaction_rating')->avg('satisfaction_rating') ?? 0;
        $totalAssets = $scopeAssets(Asset::query())->count();
        $openTickets = $scopeTickets(Ticket::query())->whereIn('status', ['open', 'assigned', 'in_progress'])->count();
        $lowStockCount = $departmentId ? null : $scopeInventory(InventoryItem::query())->whereColumn('qty_on_hand', '<=', 'min_stock')->count();
        $copyMachines = Printer::query()->when($departmentId, fn ($q) => $q->whereHas('asset', fn ($a) => $a->where('department_id', $departmentId)))->where('device_type', 'copier')->count();

        return view('dashboard', [
            'totalAssets' => $totalAssets,
            'openTickets' => $openTickets,
            'lowStockCount' => $lowStockCount,
            'kpis' => $kpi->summary(),
            'chartAssetStatus' => $assetStatus,
            'chartTicketStatus' => $ticketStatus,
            'siteLabels' => $sites->pluck('name'),
            'siteData' => $sites->pluck('assets_count'),
            'copyMachines' => $copyMachines,
            'avgRating' => $avgRating,
            'trendMonths' => $trendLabels,
            'trendReceived' => $trendReceived,
            'trendResolved' => $trendResolved,
            'period' => $period,
            'periodStart' => $start,
            'periodEnd' => $end,
            'departmentName' => $departmentId ? $user->department?->name : null,
            'isIctWide' => $isIctWide,
        ]);
    }
}

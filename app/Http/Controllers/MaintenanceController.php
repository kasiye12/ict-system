<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index()
    {
        // Assets where PM is due or overdue
        // Evaluate due dates in PHP so this works consistently with SQLite and MySQL.
        $dueAssets = Asset::with(['category', 'custodian', 'location', 'department'])
            ->where('status', 'in_service')
            ->orderBy('name')
            ->get()
            ->filter(fn (Asset $asset) => $asset->isMaintenanceDue())
            ->values();

        $workOrders = WorkOrder::with(['asset', 'assignee'])->latest()->paginate(15);
        $workOrderCounts = [
            'open' => WorkOrder::whereIn('status', ['open', 'pending'])->count(),
            'in_progress' => WorkOrder::where('status', 'in_progress')->count(),
            'completed' => WorkOrder::where('status', 'completed')->count(),
        ];

        return view('maintenance.index', compact('dueAssets', 'workOrders', 'workOrderCounts'));
    }

    public function logMaintenance(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'maintenance_date' => 'required|date',
            'notes' => 'nullable|string',
            'reset_interval' => 'required|integer|min:1',
        ]);

        DB::transaction(function() use ($asset, $data) {
            // 1. Update the asset's maintenance tracking
            $asset->update([
                'last_maintenance_date' => $data['maintenance_date'],
                'maintenance_interval_days' => $data['reset_interval'],
            ]);

            // 2. Auto-generate a Work Order for the audit trail
            WorkOrder::create([
                'wo_number' => WorkOrder::nextNumber(),
                'asset_id' => $asset->id,
                'type' => 'preventive',
                'problem' => 'Scheduled Preventive Maintenance',
                'diagnosis' => $data['notes'],
                'reported_at' => now(),
                'scheduled_at' => now(),
                'assigned_to' => auth()->id(),
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        });

        return back()->with('success', 'Preventive maintenance logged. Next schedule reset.');
    }
}

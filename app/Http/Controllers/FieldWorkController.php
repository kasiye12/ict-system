<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Department;
use App\Models\InventoryItem;
use App\Models\Location;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FieldWorkController extends Controller
{
    public function create()
    {
        $assets = Asset::where('status', 'in_service')->orderBy('name')->get();
        $inventory = InventoryItem::where('qty_on_hand', '>', 0)->orderBy('name')->get();
        
        // Fetch Master Data for Dropdowns
        $departments = Department::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        
        return view('field.create', compact('assets', 'inventory', 'departments', 'locations'));
    }

    public function store(Request $request, StockService $stockService)
    {
        $data = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'department_id' => 'nullable|exists:departments,id',
            'location_id' => 'nullable|exists:locations,id',
            'type' => 'required|in:corrective,preventive',
            'problem' => 'required|string',
            'work_performed' => 'required|string',
            'downtime_minutes' => 'required|integer|min:0',
            'parts' => 'nullable|array',
            'parts.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'parts.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function() use ($data, $stockService) {
                $wo = WorkOrder::create([
                    'wo_number' => WorkOrder::nextNumber(),
                    'asset_id' => $data['asset_id'],
                    'type' => $data['type'],
                    'source' => 'field_service',
                    'problem' => $data['problem'],
                    'work_performed' => $data['work_performed'],
                    'downtime_minutes' => $data['downtime_minutes'],
                    'reported_at' => now(),
                    'scheduled_at' => now(),
                    'completed_at' => now(),
                    'assigned_to' => auth()->id(),
                    'status' => 'completed',
                    'labor_cost' => 0,
                ]);

                $partsCost = 0;
                if (!empty($data['parts'])) {
                    foreach ($data['parts'] as $part) {
                        $item = InventoryItem::findOrFail($part['inventory_item_id']);
                        
                        $txn = $stockService->record(
                            $item, 'issue', 'out', $part['quantity'], $item->unit_cost,
                            'work_order', $wo->id, null, 'Used in field repair ' . $wo->wo_number
                        );

                        WorkOrderPart::create([
                            'work_order_id' => $wo->id,
                            'inventory_item_id' => $item->id,
                            'quantity' => $part['quantity'],
                            'unit_cost' => $item->unit_cost,
                            'stock_transaction_id' => $txn->id,
                        ]);

                        $partsCost += ($item->unit_cost * $part['quantity']);
                    }
                }

                $wo->update(['parts_cost' => $partsCost]);
                Asset::where('id', $data['asset_id'])->update(['status' => 'in_service']);
            });

            return redirect()->route('dashboard')->with('success', 'Field repair logged successfully. Inventory updated.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

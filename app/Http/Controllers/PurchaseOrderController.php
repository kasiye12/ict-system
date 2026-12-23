<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with(['supplier', 'project', 'requester'])->latest()->paginate(15);
        return view('procurement.index', compact('orders'));
    }

    public function create()
    {
        return view('procurement.create', [
            'suppliers' => Supplier::orderBy('name')->get(),
            'projects' => Project::orderBy('name')->get(),
            'assetCategories' => AssetCategory::orderBy('name')->get(),
            'inventoryCategories' => InventoryCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'project_id' => 'nullable|exists:projects,id',
            'expected_delivery' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.type' => 'required|in:asset,inventory',
        ]);

        DB::transaction(function() use ($request) {
            $total = collect($request->items)->sum(fn($i) => $i['quantity'] * $i['unit_price']);

            $po = PurchaseOrder::create([
                'po_number' => PurchaseOrder::nextNumber(),
                'supplier_id' => $request->supplier_id,
                'project_id' => $request->project_id,
                'requested_by' => auth()->id(),
                'status' => 'draft',
                'total_amount' => $total,
                'expected_delivery' => $request->expected_delivery,
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'item_name' => $item['item_name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                    'type' => $item['type'],
                ]);
            }
        });

        return redirect()->route('procurement.index')->with('success', 'Purchase Order created successfully.');
    }

    public function show(PurchaseOrder $procurement)
    {
        $procurement->load(['supplier', 'project', 'requester', 'items']);
        return view('procurement.show', compact('procurement'));
    }

    public function approve(PurchaseOrder $procurement)
    {
        if ($procurement->status !== 'draft') return back()->withErrors(['error' => 'Only draft orders can be approved.']);
        $procurement->update(['status' => 'approved']);
        return back()->with('success', 'Purchase Order approved.');
    }

    public function markOrdered(PurchaseOrder $procurement)
    {
        if ($procurement->status !== 'approved') return back()->withErrors(['error' => 'Order must be approved first.']);
        $procurement->update(['status' => 'ordered']);
        return back()->with('success', 'Order placed with supplier.');
    }

    public function receive(PurchaseOrder $procurement, StockService $stockService)
    {
        if ($procurement->status !== 'ordered') return back()->withErrors(['error' => 'Order must be marked as Ordered before receiving.']);

        DB::transaction(function() use ($procurement, $stockService) {
            foreach ($procurement->items as $item) {
                if ($item->type === 'inventory') {
                    // Find or create inventory item
                    $invItem = InventoryItem::firstOrCreate(
                        ['name' => $item->item_name],
                        [
                            'item_code' => 'PUR-' . strtoupper(substr(md5($item->item_name), 0, 6)),
                            'inventory_category_id' => 1, // Default
                            'unit' => 'pcs',
                            'unit_cost' => $item->unit_price,
                            'min_stock' => 5,
                        ]
                    );

                    // Add to stock ledger
                    $stockService->record(
                        $invItem, 'receipt', 'in', $item->quantity, $item->unit_price,
                        'purchase_order', $procurement->id, null, 'Received from PO ' . $procurement->po_number
                    );
                } 
                // Note: For Assets, you would loop and create Asset records here (simplified for now).
            }
            $procurement->update(['status' => 'received']);
        });

        return back()->with('success', 'Goods received. Inventory has been updated automatically.');
    }
}

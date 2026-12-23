<?php
namespace App\Http\Controllers;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $items = InventoryItem::with('category')
            ->when($request->q, function ($query, $q) {
                $query->where(function($w) use ($q) {
                    $w->where('item_code', 'like', "%{$q}%")
                      ->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->when($request->low, fn($q) => $q->whereColumn('qty_on_hand', '<=', 'min_stock'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('inventory.index', compact('items'));
    }

    public function create()
    {
        return view('inventory.create', [
            'categories' => InventoryCategory::orderBy('name')->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_code' => ['required', 'string', 'max:50', 'unique:inventory_items,item_code'],
            'name' => ['required', 'string', 'max:255'],
            'inventory_category_id' => ['required', 'exists:inventory_categories,id'],
            'unit' => ['required', 'string', 'max:20'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'storage_location' => ['nullable', 'string', 'max:255'],
        ]);

        // Default qty_on_hand to 0. Stock is added via adjustments.
        $data['qty_on_hand'] = 0;

        InventoryItem::create($data);

        return redirect()->route('inventory.index')->with('success', 'Inventory item created successfully.');
    }

    public function show(InventoryItem $inventory)
    {
        $transactions = $inventory->transactions()->with('user')->latest()->paginate(20);
        return view('inventory.show', compact('inventory', 'transactions'));
    }

    public function adjust(Request $request, InventoryItem $inventory, StockService $stock)
    {
        $data = $request->validate([
            'direction' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        try {
            $stock->record(
                $inventory,
                'adjustment',
                $data['direction'],
                $data['quantity'],
                (float) $inventory->unit_cost,
                'manual_adjustment',
                null,
                null,
                $data['reason']
            );
            return back()->with('success', 'Stock adjustment recorded successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['stock' => $e->getMessage()]);
        }
    }

    public function edit(InventoryItem $inventory)
    {
        return view("inventory.edit", [
            "inventory" => $inventory,
            "categories" => InventoryCategory::orderBy("name")->get()
        ]);
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        $data = $request->validate([
            "item_code" => ["required", "string", "max:50", Rule::unique("inventory_items")->ignore($inventory->id)],
            "name" => ["required", "string", "max:255"],
            "inventory_category_id" => ["required", "exists:inventory_categories,id"],
            "unit" => ["required", "string", "max:20"],
            "min_stock" => ["required", "integer", "min:0"],
            "unit_cost" => ["required", "numeric", "min:0"],
            "storage_location" => ["nullable", "string", "max:255"],
        ]);

        $inventory->update($data);

        return redirect()->route("inventory.show", $inventory)->with("success", "Item updated successfully.");
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete();
        return redirect()->route("inventory.index")->with("success", "Item deleted successfully.");
    }
}
<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\InventoryItem;
use App\Models\Printer;
use App\Models\PrinterTransaction;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrinterController extends Controller
{
    public function index()
    {
        $printers = Printer::with('asset')->latest()->paginate(15);
        return view('printers.index', compact('printers'));
    }

    public function create()
    {
        // Only assets that are not already printers
        $assets = Asset::whereNotIn('id', Printer::pluck('asset_id'))->orderBy('name')->get();
        return view('printers.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'device_type' => ['required', Rule::in(['printer', 'copier', 'scanner', 'multifunction'])],
            'asset_id' => ['required', 'exists:assets,id', 'unique:printers,asset_id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'serial_no' => ['nullable', 'string', 'max:255'],
            'compatible_toners' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        if (!empty($data['compatible_toners'])) {
            $data['compatible_toners'] = array_map('trim', explode(',', $data['compatible_toners']));
        }

        Printer::create($data);

        return redirect()->route('printers.index')->with('success', 'Printer registered successfully.');
    }

    public function show(Printer $printer)
    {
        $printer->load(['asset', 'transactions.item', 'transactions.technician']);
        $inventoryItems = InventoryItem::orderBy('name')->get();
        return view('printers.show', compact('printer', 'inventoryItems'));
    }

    public function logTransaction(Request $request, Printer $printer, StockService $stockService)
    {
        $data = $request->validate([
            'device_type' => ['required', Rule::in(['printer', 'copier', 'scanner', 'multifunction'])],
            'type' => ['required', Rule::in(['refill', 'replace', 'service'])],
            'inventory_item_id' => ['nullable', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'counter_reading' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        if (in_array($data['type'], ['refill', 'replace']) && empty($data['inventory_item_id'])) {
            return back()->withErrors(['inventory_item_id' => 'You must select the consumable used from inventory.']);
        }

        if (!empty($data['inventory_item_id'])) {
            $item = InventoryItem::findOrFail($data['inventory_item_id']);
            
            // Deduct from stock
            try {
                $stockService->record(
                    $item,
                    'issue',
                    'out',
                    $data['quantity'],
                    (float) $item->unit_cost,
                    'printer_transaction',
                    $printer->id,
                    "Printer {$printer->brand} {$printer->model}",
                    "Used for {$data['type']}",
                    auth()->id()
                );
            } catch (\Throwable $e) {
                return back()->withErrors(['stock' => $e->getMessage()]);
            }

            $data['cost'] = $item->unit_cost * $data['quantity'];
        }

        $data['printer_id'] = $printer->id;
        $data['technician_id'] = auth()->id();

        PrinterTransaction::create($data);

        return back()->with('success', 'Printer transaction recorded and inventory updated.');
    }
}

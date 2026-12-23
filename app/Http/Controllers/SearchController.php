<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\InventoryItem;
use App\Models\Ticket;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $q = $request->input('q');

        if (!$q || strlen($q) < 2) {
            return response()->json([]);
        }

        // 1. Search Assets
        $assets = Asset::where('name', 'like', "%{$q}%")
            ->orWhere('asset_code', 'like', "%{$q}%")
            ->orWhere('serial_no', 'like', "%{$q}%")
            ->take(5)->get()->map(function($a) {
                return [
                    'type' => 'Asset',
                    'title' => $a->name . ' (' . $a->asset_code . ')',
                    'url' => route('assets.show', $a),
                    'icon' => 'M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25'
                ];
            });

        // 2. Search Tickets
        $tickets = Ticket::where('ticket_no', 'like', "%{$q}%")
            ->orWhere('description', 'like', "%{$q}%")
            ->take(5)->get()->map(function($t) {
                return [
                    'type' => 'Ticket',
                    'title' => $t->ticket_no . ' — ' . \Illuminate\Support\Str::limit($t->description, 30),
                    'url' => route('tickets.show', $t),
                    'icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z'
                ];
            });

        // 3. Search Inventory
        $inventory = InventoryItem::where('name', 'like', "%{$q}%")
            ->orWhere('item_code', 'like', "%{$q}%")
            ->take(5)->get()->map(function($i) {
                return [
                    'type' => 'Inventory',
                    'title' => $i->name . ' (Stock: ' . $i->qty_on_hand . ')',
                    'url' => route('inventory.show', $i),
                    'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'
                ];
            });

        // Combine results
        $results = $assets->concat($tickets)->concat($inventory);

        return response()->json($results);
    }
}

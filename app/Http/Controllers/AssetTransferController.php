<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransfer;
use Illuminate\Http\Request;

class AssetTransferController extends Controller
{
    public function store(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'to_user_id' => ['nullable', 'exists:users,id'],
            'to_location' => ['nullable', 'string', 'max:255'],
            'transfer_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        if (!$request->to_user_id && !$request->to_location) {
            return back()->withErrors(['to_user_id' => 'You must provide a new user or a new location.']);
        }

        // 1. Record the transfer history
        AssetTransfer::create([
            'asset_id' => $asset->id,
            'from_location' => $asset->location->name ?? 'Central Store',
            'to_location' => $data['to_location'],
            'from_user_id' => $asset->custodian_id,
            'to_user_id' => $data['to_user_id'],
            'transfer_date' => $data['transfer_date'],
            'reason' => $data['reason'],
            'approved_by' => auth()->id(),
        ]);

        // 2. Update the live asset record
        $updates = [];
        if ($request->to_user_id) $updates['custodian_id'] = $request->to_user_id;
        
        // If the location text matches an existing location name, set the location_id
        if ($request->to_location) {
            $loc = \App\Models\Location::where('name', $request->to_location)->first();
            if ($loc) {
                $updates['location_id'] = $loc->id;
            }
        }
        
        $asset->update($updates);

        return back()->with('success', 'Asset transferred successfully. History updated.');
    }
}

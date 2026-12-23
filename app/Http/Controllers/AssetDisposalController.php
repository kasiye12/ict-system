<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetDisposal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetDisposalController extends Controller
{
    public function store(Request $request, Asset $asset)
    {
        if ($asset->status === 'disposed') {
            return back()->withErrors(['error' => 'This asset has already been disposed.']);
        }

        $data = $request->validate([
            'disposal_date' => ['required', 'date'],
            'method' => ['required', Rule::in(['sold', 'scrapped', 'donated', 'stolen', 'returned'])],
            'residual_value' => ['nullable', 'numeric', 'min:0'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        // 1. Create Disposal Record
        AssetDisposal::create([
            'asset_id' => $asset->id,
            'disposal_date' => $data['disposal_date'],
            'method' => $data['method'],
            'residual_value' => $data['residual_value'] ?? 0,
            'reason' => $data['reason'],
            'approved_by' => auth()->id(),
        ]);

        // 2. Update Asset Status
        $asset->update([
            'status' => 'disposed',
            'disposal_date' => $data['disposal_date']
        ]);

        return back()->with('success', 'Asset disposed permanently. It will no longer appear in active lists.');
    }
}

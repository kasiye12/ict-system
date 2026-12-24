<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\OutsourcedMaintenance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutsourcedMaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = OutsourcedMaintenance::with(['asset', 'creator'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('year')) $query->whereYear('requested_at', $request->integer('year'));

        $records = $query->paginate(15)->withQueryString();
        $year = $request->integer('year') ?: now()->year;
        $yearQuery = OutsourcedMaintenance::whereYear('requested_at', $year);
        $summary = [
            'records' => (clone $yearQuery)->count(),
            'approved' => (clone $yearQuery)->sum('approved_amount'),
            'actual' => (clone $yearQuery)->sum('actual_cost'),
            'paid' => (clone $yearQuery)->sum('paid_amount'),
            'outstanding' => max(0, (float) (clone $yearQuery)->sum('actual_cost') - (float) (clone $yearQuery)->sum('paid_amount')),
        ];
        return view('outsourced-maintenance.index', compact('records', 'summary', 'year'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'vendor_name' => ['required', 'string', 'max:255'],
            'vendor_contact' => ['nullable', 'string', 'max:255'],
            'contract_reference' => ['nullable', 'string', 'max:100'],
            'work_scope' => ['required', 'string'],
            'requested_at' => ['required', 'date'],
            'scheduled_start' => ['nullable', 'date'],
            'scheduled_end' => ['nullable', 'date', 'after_or_equal:scheduled_start'],
            'quotation_amount' => ['nullable', 'numeric', 'min:0'],
            'approved_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['status'] = 'requested';
        $data['created_by'] = $request->user()->id;
        OutsourcedMaintenance::create($data);
        return redirect()->route('outsourced-maintenance.index')->with('success', 'Outsourced maintenance request created.');
    }

    public function update(Request $request, OutsourcedMaintenance $outsourcedMaintenance)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['requested', 'approved', 'in_progress', 'completed', 'rejected'])],
            'approved_amount' => ['nullable', 'numeric', 'min:0'],
            'actual_cost' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'invoice_number' => ['nullable', 'string', 'max:100'],
            'payment_status' => ['required', Rule::in(['unpaid', 'partial', 'paid'])],
            'notes' => ['nullable', 'string'],
        ]);
        $actual = (float) ($data['actual_cost'] ?? $outsourcedMaintenance->actual_cost);
        $paid = (float) ($data['paid_amount'] ?? $outsourcedMaintenance->paid_amount);
        if ($paid > $actual) {
            return back()->withErrors(['paid_amount' => 'Paid amount cannot exceed actual maintenance cost.'])->withInput();
        }
        $data['approved_amount'] = $data['approved_amount'] ?? $outsourcedMaintenance->approved_amount;
        $data['actual_cost'] = $actual;
        $data['paid_amount'] = $paid;
        $outsourcedMaintenance->update($data);
        return back()->with('success', 'Outsourced maintenance and cost details updated.');
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\CctvCamera;
use App\Models\ErpIncident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class SpecializedController extends Controller
{
    // --- CCTV ---
    public function cctvIndex()
    {
        $cameras = CctvCamera::with('asset')->latest()->paginate(15);
        return view('specialized.cctv.index', compact('cameras'));
    }

    public function cctvStore(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'asset_id' => ['required', 'exists:assets,id'],
            'camera_code' => ['required', 'string', 'max:50', 'unique:cctv_cameras,camera_code'],
            'location' => ['required', 'string', 'max:255'],
            'ip_address' => ['nullable', 'ip'],
            'dvr_nvr' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['operational', 'offline', 'faulty', 'maintenance'])],
        ]);

        CctvCamera::create($data);
        return redirect()->route('cctv.index')->with('success', 'CCTV Camera added.');
    }

    // --- ERP (Standard List) ---
    public function erpIndex()
    {
        $incidents = ErpIncident::with("department")->latest()->paginate(15);
        $departments = \App\Models\Department::orderBy("name")->get();
        return view("specialized.erp.index", compact("incidents", "departments"));
    }

    public function erpStore(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'module' => ['required', 'string', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'solution' => ['nullable', 'string'],
            'reported_at' => ['required', 'date'],
        ]);

        $data['status'] = 'open';
        ErpIncident::create($data);

        return redirect()->route('erp.index')->with('success', 'ERP Incident logged.');
    }

    // --- ERP (Formatted Report based on your image) ---
    public function erpReport(Request $request)
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->startOfMonth();
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfMonth();

        $incidents = ErpIncident::whereBetween('reported_at', [$startDate, $endDate])
            ->orderBy('reported_at', 'asc')
            ->get();

        return view('specialized.erp.report', compact('incidents', 'startDate', 'endDate'));
    }

    public function erpUpdate(Request $request, ErpIncident $incident)
    {
        $data = $request->validate([
            "department_id" => ["required", "exists:departments,id"],
            "module" => ["required", "string", "max:100"],
            "quantity" => ["nullable", "integer", "min:1"],
            "description" => ["required", "string"],
            "solution" => ["nullable", "string"],
            "status" => ["required", "in:open,in_progress,resolved,closed"],
        ]);

        // If status is resolved/closed, set the resolved_at time if it wasn	 already
        if (in_array($data["status"], ["resolved", "closed"]) && !$incident->resolved_at) {
            $data["resolved_at"] = now();
        }

        $incident->update($data);

        return back()->with("success", "ERP Incident updated successfully.");
    }
}
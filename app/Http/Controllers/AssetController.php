<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Department;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $assets = Asset::with(['category', 'department', 'custodian', 'location'])
            ->when($request->q, function ($query, $q) {
                $query->where(function($w) use ($q) {
                    $w->where('asset_code', 'like', "%{$q}%")
                      ->orWhere('name', 'like', "%{$q}%")
                      ->orWhere('serial_no', 'like', "%{$q}%")
                      ->orWhere('brand', 'like', "%{$q}%");
                });
            })
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->category, fn($q, $v) => $q->where('asset_category_id', $v))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('assets.index', [
            'assets' => $assets,
            'categories' => AssetCategory::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view("assets.create", [
            "categories" => AssetCategory::orderBy("name")->get(),
            "departments" => Department::orderBy("name")->get(),
            "locations" => Location::orderBy("name")->get(),
            "suppliers" => Supplier::orderBy("name")->get(),
            "users" => User::orderBy("name")->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_code' => ['required', 'string', 'max:100', 'unique:assets,asset_code'],
            'name' => ['required', 'string', 'max:255'],
            'asset_category_id' => ['required', 'exists:asset_categories,id'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_no' => ['nullable', 'string', 'max:255', Rule::unique('assets', 'serial_no')->whereNotNull('serial_no')],
            'specifications' => ['nullable', 'string'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_reference' => ['nullable', 'string', 'max:255'],
            'warranty_end' => ['nullable', 'date'],
            'custodian_id' => ['nullable', 'exists:users,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'condition' => ['required', Rule::in(['new', 'good', 'fair', 'poor', 'damaged'])],
            'status' => ['required', Rule::in(['in_service', 'under_maintenance', 'damaged', 'disposed'])],
            'installation_date' => ['nullable', 'date'],
            'last_maintenance_date' => ['nullable', 'date'],
            'maintenance_interval_days' => ['required', 'integer', 'min:1'],
        ]);

        Asset::create($data);

        return redirect()->route('assets.index')->with('success', 'Asset registered successfully for TNT Construction.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['category', 'supplier', 'custodian', 'department', 'location', 'transfers', 'workOrders', 'disposals', 'computerSpec']);
        return view('assets.show', compact('asset'));
    }

    public function updateComputerSpec(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'processor' => 'nullable|string|max:100',
            'ram_size' => 'nullable|string|max:50',
            'storage_type' => 'nullable|string|max:20',
            'storage_size' => 'nullable|string|max:50',
            'operating_system' => 'nullable|string|max:100',
            'ip_address' => 'nullable|string|max:50',
            'mac_address' => 'nullable|string|max:50',
            'hostname' => 'nullable|string|max:100',
        ]);

        \App\Models\ComputerSpec::updateOrCreate(
            ['asset_id' => $asset->id],
            $data
        );

        return back()->with('success', 'Computer specifications updated.');
    }

    public function edit(Asset $asset)
    {
        $asset->load("computerSpec");
        return view("assets.edit", [
            "asset" => $asset,
            "categories" => AssetCategory::orderBy("name")->get(),
            "departments" => Department::orderBy("name")->get(),
            "locations" => Location::orderBy("name")->get(),
            "suppliers" => Supplier::orderBy("name")->get(),
            "users" => User::orderBy("name")->get(),
        ]);
    }

    public function update(Request $request, Asset $asset)
    {
        $data = $request->validate([
            "asset_code" => ["required", "string", "max:100", Rule::unique("assets")->ignore($asset->id)],
            "name" => ["required", "string", "max:255"],
            "asset_category_id" => ["required", "exists:asset_categories,id"],
            "brand" => ["nullable", "string", "max:100"],
            "model" => ["nullable", "string", "max:100"],
            "serial_no" => ["nullable", "string", "max:255"],
            "purchase_date" => ["nullable", "date"],
            "purchase_cost" => ["nullable", "numeric", "min:0"],
            "supplier_id" => ["nullable", "exists:suppliers,id"],
            "warranty_end" => ["nullable", "date"],
            "custodian_id" => ["nullable", "exists:users,id"],
            "department_id" => ["nullable", "exists:departments,id"],
            "location_id" => ["nullable", "exists:locations,id"],
            "condition" => ["required", Rule::in(["new", "good", "fair", "poor", "damaged"])],
            "status" => ["required", Rule::in(["in_service", "under_maintenance", "damaged", "disposed"])],
        ]);

        $asset->update($data);

        return redirect()->route("assets.show", $asset)->with("success", "Asset updated successfully.");
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route("assets.index")->with("success", "Asset deleted successfully.");
    }
}
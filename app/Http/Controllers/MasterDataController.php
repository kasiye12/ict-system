<?php
namespace App\Http\Controllers;

use App\Models\ActivityCategory;
use App\Models\AssetCategory;
use App\Models\Branch;
use App\Models\Department;
use App\Models\InventoryCategory;
use App\Models\Location;
use App\Models\Project;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    public function index()
    {
        AssetCategory::firstOrCreate(['code' => 'CPY'], ['name' => 'Photocopiers / Copy Machines']);

        return view('master.index', [
            'branches' => Branch::withCount('locations')->get(),
            'departments' => Department::all(),
            'locations' => Location::with('branch')->get(),
            'projects' => Project::all(),
            'assetCategories' => AssetCategory::orderBy('name')->get(),
            'inventoryCategories' => InventoryCategory::orderBy('name')->get(),
            'ticketCategories' => TicketCategory::orderBy('name')->get(),
            'activityCategories' => ActivityCategory::orderBy('name')->get(),
        ]);
    }

    // ==== BRANCHES ====
    public function storeBranch(Request $request) {
        Branch::create($request->validate(['name'=>'required|string|max:100','code'=>'required|string|max:20|unique:branches,code']));
        return back()->with('success', 'Branch created.');
    }
    public function updateBranch(Request $request, Branch $branch) {
        $branch->update($request->validate([
            'name'=>'required|string|max:100',
            'code'=>['required','string','max:20',Rule::unique('branches','code')->ignore($branch->id)]
        ]));
        return back()->with('success', 'Branch updated.');
    }
    public function destroyBranch(Branch $branch) {
        $branch->delete();
        return back()->with('success', 'Branch deleted.');
    }

    // ==== DEPARTMENTS ====
    public function storeDepartment(Request $request) {
        Department::create($request->validate(['name'=>'required|string|max:100','code'=>'required|string|max:20|unique:departments,code']));
        return back()->with('success', 'Department created.');
    }
    public function updateDepartment(Request $request, Department $department) {
        $department->update($request->validate([
            'name'=>'required|string|max:100',
            'code'=>['required','string','max:20',Rule::unique('departments','code')->ignore($department->id)]
        ]));
        return back()->with('success', 'Department updated.');
    }
    public function destroyDepartment(Department $department) {
        $department->delete();
        return back()->with('success', 'Department deleted.');
    }

    // ==== PROJECT SITES ====
    public function storeProject(Request $request) {
        Project::create($request->validate(['name'=>'required|string|max:150','code'=>'required|string|max:50|unique:projects,code','site_location'=>'nullable|string|max:150']));
        return back()->with('success', 'Project created.');
    }
    public function updateProject(Request $request, Project $project) {
        $project->update($request->validate([
            'name'=>'required|string|max:150',
            'code'=>['required','string','max:50',Rule::unique('projects','code')->ignore($project->id)],
            'site_location'=>'nullable|string|max:150'
        ]));
        return back()->with('success', 'Project updated.');
    }
    public function destroyProject(Project $project) {
        $project->delete();
        return back()->with('success', 'Project deleted.');
    }

    // ==== LOCATIONS ====
    public function storeLocation(Request $request) {
        Location::create($request->validate(['branch_id'=>'required|exists:branches,id','name'=>'required|string|max:100']));
        return back()->with('success', 'Location created.');
    }
    public function updateLocation(Request $request, Location $location) {
        $location->update($request->validate(['branch_id'=>'required|exists:branches,id','name'=>'required|string|max:100']));
        return back()->with('success', 'Location updated.');
    }
    public function destroyLocation(Location $location) {
        $location->delete();
        return back()->with('success', 'Location deleted.');
    }

    // ==== ASSET CATEGORIES ====
    public function storeAssetCategory(Request $request) {
        AssetCategory::create($request->validate(['name'=>'required|string|max:100|unique:asset_categories,name','code'=>'required|string|max:20|unique:asset_categories,code']));
        return back()->with('success', 'Asset Category created.');
    }
    public function updateAssetCategory(Request $request, AssetCategory $assetCategory) {
        $assetCategory->update($request->validate([
            'name'=>['required','string','max:100',Rule::unique('asset_categories','name')->ignore($assetCategory->id)],
            'code'=>['required','string','max:20',Rule::unique('asset_categories','code')->ignore($assetCategory->id)]
        ]));
        return back()->with('success', 'Asset Category updated.');
    }
    public function destroyAssetCategory(AssetCategory $assetCategory) {
        $assetCategory->delete();
        return back()->with('success', 'Asset Category deleted.');
    }

    // ==== INVENTORY CATEGORIES ====
    public function storeInventoryCategory(Request $request) {
        InventoryCategory::create($request->validate(['name'=>'required|string|max:100|unique:inventory_categories,name']));
        return back()->with('success', 'Inventory Category created.');
    }
    public function updateInventoryCategory(Request $request, InventoryCategory $inventoryCategory) {
        $inventoryCategory->update($request->validate([
            'name'=>['required','string','max:100',Rule::unique('inventory_categories','name')->ignore($inventoryCategory->id)]
        ]));
        return back()->with('success', 'Inventory Category updated.');
    }
    public function destroyInventoryCategory(InventoryCategory $inventoryCategory) {
        $inventoryCategory->delete();
        return back()->with('success', 'Inventory Category deleted.');
    }

    // ==== TICKET CATEGORIES ====
    public function storeTicketCategory(Request $request) {
        TicketCategory::create($request->validate(['name'=>'required|string|max:100|unique:ticket_categories,name']));
        return back()->with('success', 'Ticket Category created.');
    }
    public function updateTicketCategory(Request $request, TicketCategory $ticketCategory) {
        $ticketCategory->update($request->validate([
            'name'=>['required','string','max:100',Rule::unique('ticket_categories','name')->ignore($ticketCategory->id)]
        ]));
        return back()->with('success', 'Ticket Category updated.');
    }
    public function destroyTicketCategory(TicketCategory $ticketCategory) {
        $ticketCategory->delete();
        return back()->with('success', 'Ticket Category deleted.');
    }

    // ==== ACTIVITY CATEGORIES ====
    public function storeActivityCategory(Request $request) {
        ActivityCategory::create($request->validate(['name'=>'required|string|max:100|unique:activity_categories,name']));
        return back()->with('success', 'Activity Category created.');
    }
    public function updateActivityCategory(Request $request, ActivityCategory $activityCategory) {
        $activityCategory->update($request->validate([
            'name'=>['required','string','max:100',Rule::unique('activity_categories','name')->ignore($activityCategory->id)]
        ]));
        return back()->with('success', 'Activity Category updated.');
    }
    public function destroyActivityCategory(ActivityCategory $activityCategory) {
        $activityCategory->delete();
        return back()->with('success', 'Activity Category deleted.');
    }
}

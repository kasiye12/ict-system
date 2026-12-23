<?php
namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\User;
use App\Models\WorkPlan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkPlanController extends Controller
{
    public function index()
    {
        $plans = WorkPlan::with('creator')
            ->withCount('activities')
            ->latest()
            ->paginate(15);
        return view('workplans.index', compact('plans'));
    }

    public function create()
    {
        return view('workplans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period_type' => ['required', Rule::in(['weekly', 'monthly', 'quarterly', 'yearly'])],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
        ]);

        $data['fiscal_year'] = date('Y', strtotime($data['period_start']));
        $data['created_by'] = auth()->id();
        $data['status'] = 'draft';

        $plan = WorkPlan::create($data);

        return redirect()->route('workplans.show', $plan)->with('success', 'Work Plan created. You can now add activities.');
    }

    public function show(WorkPlan $workplan)
    {
        $workplan->load(['activities.category', 'activities.assignee']);
        $categories = ActivityCategory::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        return view('workplans.show', compact('workplan', 'categories', 'users'));
    }

    public function storeActivity(Request $request, WorkPlan $workplan)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'activity_category_id' => ['required', 'exists:activity_categories,id'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'deadline' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'expected_result' => ['nullable', 'string'],
        ]);

        $data['work_plan_id'] = $workplan->id;
        $data['reference_no'] = Activity::nextReference();
        $data['status'] = 'planned';
        $data['progress_pct'] = 0;

        Activity::create($data);

        return back()->with('success', 'Activity added to plan.');
    }

    public function updateActivity(Request $request, WorkPlan $workplan, Activity $activity)
    {
        $data = $request->validate([
            'progress_pct' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', Rule::in(['planned', 'in_progress', 'completed', 'delayed', 'cancelled', 'on_hold'])],
            'actual_work' => ['nullable', 'string'],
        ]);

        if ($data['progress_pct'] == 100 && $data['status'] !== 'completed') {
            $data['status'] = 'completed';
            $data['actual_completion'] = now();
        }

        $activity->update($data);

        return back()->with('success', 'Activity progress updated.');
    }
}

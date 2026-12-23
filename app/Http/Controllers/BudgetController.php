<?php
namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expenditure;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->year ?? now()->year;
        $budgets = Budget::where('fiscal_year', $year)->get();
        
        $totalAllocated = $budgets->sum('allocated_amount');
        $totalSpent = $budgets->sum(fn($b) => $b->totalSpent());
        $utilization = $totalAllocated > 0 ? round(($totalSpent / $totalAllocated) * 100, 2) : 0;

        $projects = Project::orderBy('name')->get();

        return view('budgets.index', compact('budgets', 'year', 'totalAllocated', 'totalSpent', 'utilization', 'projects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fiscal_year' => ['required', 'integer'],
            'category' => ['required', 'string'],
            'allocated_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        Budget::create($data);
        return back()->with('success', 'Budget category created.');
    }

    public function storeExpenditure(Request $request, Budget $budget)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string'],
            'project_id' => ['nullable', 'exists:projects,id'],
        ]);

        $data['budget_id'] = $budget->id;
        $data['user_id'] = auth()->id();
        Expenditure::create($data);

        return back()->with('success', 'Expenditure recorded and allocated to site.');
    }

    // NEW: Site-by-Site Spending Report
    public function siteReport(Request $request)
    {
        $year = $request->year ?? now()->year;
        
        // Group expenditures by project
        $projects = Project::withSum(['expenditures' => function($q) use ($year) {
            $q->whereYear('expense_date', $year);
        }], 'amount')->get();

        $totalSpent = $projects->sum('expenditures_sum_amount');
        
        // Unallocated spending (Head office / General)
        $unallocated = Expenditure::whereNull('project_id')
            ->whereYear('expense_date', $year)->sum('amount');

        return view('budgets.sites', compact('projects', 'year', 'totalSpent', 'unallocated'));
    }
}

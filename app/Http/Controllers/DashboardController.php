<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{


    public function index()
{
    $userId = Auth::id();
    $now = Carbon::now();

    // Current month budget
    $budget = Budget::where('user_id', $userId)
        ->where('month', $now->format('Y-m'))
        ->first();

    $totalBudget = $budget->total_budget ?? 0;

    // Total spent
    $totalSpent = Expense::where('user_id', $userId)
        ->whereMonth('expense_date', $now->month)
        ->whereYear('expense_date', $now->year)
        ->sum('amount');

    $remaining = $totalBudget - $totalSpent;

    // Budget alert
    $budgetExceeded = $totalBudget > 0 && $totalSpent > $totalBudget;

    // Category-wise summary + alerts
    $categorySummary = Expense::with('category')
        ->selectRaw('category_id, SUM(amount) as total')
        ->where('user_id', $userId)
        ->whereMonth('expense_date', $now->month)
        ->whereYear('expense_date', $now->year)
        ->groupBy('category_id')
        ->get()
        ->map(function ($item) {
            $item->limit_exceeded =
                $item->category &&
                $item->category->monthly_limit !== null &&
                $item->total > $item->category->monthly_limit;

            return $item;
        });


        $chartLabels = [];
$chartData = [];

foreach ($categorySummary as $item) {
    if ($item->category) {
        $chartLabels[] = $item->category->name;
        $chartData[] = $item->total;
    }
}
return view('dashboard', compact(
    'totalBudget',
    'totalSpent',
    'remaining',
    'budgetExceeded',
    'categorySummary',
    'chartLabels',
    'chartData'
));
}

}

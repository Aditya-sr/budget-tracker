<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $currentMonth = Carbon::now()->format('Y-m');

        $budget = Budget::where('user_id', Auth::id())
            ->where('month', $currentMonth)
            ->first();

        return view('budget.index', compact('budget', 'currentMonth'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'month' => 'required',
            'total_budget' => 'required|numeric|min:1',
        ]);

        Budget::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'month' => $request->month,
            ],
            [
                'total_budget' => $request->total_budget,
            ]
        );

        return redirect()->back()->with('success', 'Budget saved successfully');
    }
}

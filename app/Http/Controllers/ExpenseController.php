<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // List expenses + form
    public function index()
    {
        $expenses = Expense::with('category')
            ->where('user_id', Auth::id())
            ->orderBy('expense_date', 'desc')
            ->get();

        $categories = Category::where('user_id', Auth::id())->get();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    // Store expense
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        Expense::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'note' => $request->note,
        ]);

        return redirect()->back()->with('success', 'Expense added successfully');
    }

    public function edit(Expense $expense)
    {
        // Authorization remove ki
        $categories = Auth::user()->categories;
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        // Authorization remove ki
        $expense->update($request->only([
            'category_id',
            'amount',
            'expense_date',
            'note'
        ]));

        return redirect()->route('expenses.index')->with('success', 'Expense updated');
    }

    public function destroy(Expense $expense)
    {
        // Authorization remove ki
        $expense->delete();

        return redirect()->back()->with('success', 'Expense deleted');
    }

}

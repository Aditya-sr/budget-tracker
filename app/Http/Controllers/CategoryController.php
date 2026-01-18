<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // List categories + form
    public function index()
    {
        $categories = Category::where('user_id', Auth::id())->get();

        return view('categories.index', compact('categories'));
    }

    // Store category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'monthly_limit' => 'nullable|numeric|min:0',
        ]);

        Category::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'monthly_limit' => $request->monthly_limit,
        ]);

        return redirect()->back()->with('success', 'Category added successfully');
    }
}

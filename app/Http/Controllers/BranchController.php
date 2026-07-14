<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {

        $branches = Branch::withCount('shipments')->get();
        return view('branches.index', compact('branches'));
    }
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:branches,name',
        'city' => 'required|string|max:255',
        'address' => 'required|string|max:255',
    ]);

   
    $validated['code'] = strtoupper(str_replace(' ', '-', $validated['name']));

    Branch::create($validated);

    return redirect()->route('branches.index')->with('success', 'New Logistics Hub registered successfully!');
}
}

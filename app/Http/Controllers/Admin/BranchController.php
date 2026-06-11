<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->get();
        return view('admin.adminbranches.index', compact('branches'));
    }

    
    public function create()
    {
        return view('admin.AdminBranches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_code' => 'required|unique:branches,branch_code',
            'name'        => 'required',
            'city'        => 'required',
            'phone'       => 'required',
            'status'      => 'required|in:active,inactive',
        ]);

        Branch::create($request->all());

        return redirect()->route('admin.branches.index')
                         ->with('success', 'Branch added successfully!');
    }

    public function edit(Branch $branch)
    {
        return view('admin.adminbranches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'branch_code' => 'required|unique:branches,branch_code,' . $branch->id,
            'name'        => 'required',
            'city'        => 'required',
            'phone'       => 'required',
            'status'      => 'required|in:active,inactive',
        ]);

        $branch->update($request->all());

        return redirect()->route('admin.branches.index')
                         ->with('success', 'Branch updated successfully!');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()->route('admin.branches.index')
                         ->with('success', 'Branch deleted!');
    }
}
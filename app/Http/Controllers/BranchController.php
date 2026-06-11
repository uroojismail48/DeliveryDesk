<?php
 
namespace App\Http\Controllers;
 
use App\Models\Branch;
 
class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::orderBy('city')->get();
        return view('user.branches.index', compact('branches'));
    }
 
    public function show(Branch $branch)
    {
        return view('user.branches.show', compact('branch'));
    }
}
 
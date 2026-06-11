<?php

namespace App\Http\Controllers;
 use App\Models\User;

abstract class Controller
{
   

public function agents()
{
    $agents = User::where('role', 'agent')
        ->latest()
        ->get();

    $customersCount = User::count();

    return view('admin.agents', compact(
        'agents',
        'customersCount'
    ));
}
}

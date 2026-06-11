<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CourierRegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // ── Validation ──
        $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users',
            'phone'      => 'required|string|max:20',
            'password'   => 'required|confirmed|min:8',
            'role'       => 'nullable|string|in:user,admin,agent',
            'admin_code' => 'nullable|string',
        ]);

        // ── Determine Role ──
        $role = 'user'; // default

        if ($request->role === 'admin') {
            if ($request->admin_code !== 'Adminpakistan22') {
                return back()
                    ->withInput()
                    ->withErrors(['admin_code' => 'Invalid admin authorization code.']);
            }
            $role = 'admin';

        } elseif ($request->role === 'agent') {
            if ($request->admin_code !== 'Agentpakistan22') {
                return back()
                    ->withInput()
                    ->withErrors(['admin_code' => 'Invalid agent authorization code.']);
            }
            $role = 'agent';
        }

        // ── Create User ──
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => $role,
        ]);

        Auth::login($user);

        // ── Redirect Based on Role ──
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome Admin! Your account has been created.');
        }

        if ($role === 'agent') {
            return redirect()->route('agent.dashboard')
                ->with('success', 'Welcome Agent! Your account has been created.');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Welcome! Your account has been created.');
    }
}
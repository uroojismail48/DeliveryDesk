<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'topic'   => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title'   => 'New Contact Message: ' . ($request->topic ?: 'General Inquiry'),
                'message' => 'From: ' . $request->name . ' (' . $request->email . ')' .
                             ($request->phone ? ' | Phone: ' . $request->phone : '') .
                             ' — ' . $request->message,
                'is_read' => false,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your message has been sent. We will get back to you shortly.',
            ]);
        }

        return back()->with('success', 'Your message has been sent successfully.');
    }
}
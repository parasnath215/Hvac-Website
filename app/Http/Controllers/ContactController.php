<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'requirement' => 'nullable|string|max:255',
            'message' => 'nullable|string',
        ]);

        Enquiry::create($validated);

        return redirect()->back()->with('success', 'Enquiry submitted successfully!');
    }
}

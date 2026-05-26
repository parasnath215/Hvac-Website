<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::orderBy('created_at', 'desc')->get();
        return Inertia::render('admin/AdminEnquiries', [
            'enquiries' => $enquiries
        ]);
    }

    public function markAsRead(Enquiry $enquiry)
    {
        $enquiry->update(['is_read' => true]);
        return redirect()->back()->with('success', 'Enquiry marked as read.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();
        return redirect()->back()->with('success', 'Enquiry deleted.');
    }
}

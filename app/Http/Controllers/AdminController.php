<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Agent;
use App\Models\Inquiry;
use App\Models\PropertyVisit;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProperties = Property::count();
        $totalAgents = Agent::count();
        $totalInquiries = Inquiry::count();
        $totalVisits = PropertyVisit::count();
        $recentProperties = Property::with(['user', 'images'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProperties', 
            'totalAgents', 
            'totalInquiries', 
            'totalVisits', 
            'recentProperties'
        ));
    }

    public function properties()
    {
        $properties = Property::with(['user', 'images'])->latest()->paginate(10);
        return view('admin.properties', compact('properties'));
    }

    public function agents()
    {
        $agents = Agent::latest()->paginate(10);
        return view('admin.agents', compact('agents'));
    }

    public function customers()
    {
        $customers = \App\Models\User::where('role', 'buyer')->latest()->paginate(10);
        return view('admin.customers', compact('customers'));
    }

    public function toggleCustomerStatus(\App\Models\User $user)
    {
        $user->status = $user->status === 'active' ? 'blocked' : 'active';
        $user->save();
        
        $action = $user->status === 'active' ? 'unblocked' : 'blocked';
        return redirect()->back()->with('success', "Customer account has been {$action}.");
    }

    public function inquiries()
    {
        $inquiries = \App\Models\Inquiry::with(['user', 'property'])->latest()->paginate(10);
        return view('admin.inquiries', compact('inquiries'));
    }

    public function replyInquiry(Request $request, \App\Models\Inquiry $inquiry)
    {
        $request->validate(['reply' => 'required|string']);
        
        $inquiry->update([
            'reply' => $request->reply,
            'status' => 'replied'
        ]);

        return redirect()->back()->with('success', 'Reply sent successfully.');
    }

    public function readInquiry(\App\Models\Inquiry $inquiry)
    {
        if ($inquiry->status === 'unread') {
            $inquiry->update(['status' => 'read']);
        }
        return redirect()->back()->with('success', 'Inquiry marked as read.');
    }
}

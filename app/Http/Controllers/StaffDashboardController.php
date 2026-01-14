<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_leads' => \App\Domains\Leads\Lead::count(),
            'active_projects' => \App\Domains\Projects\Project::where('status', '!=', 'completed')->count(),
            'pending_service_requests' => \App\Domains\Projects\ServiceRequest::where('status', 'open')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

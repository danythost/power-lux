<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        $leads = \App\Domains\Leads\Lead::latest()->paginate(10);
        return view('admin.leads.index', compact('leads'));
    }
}

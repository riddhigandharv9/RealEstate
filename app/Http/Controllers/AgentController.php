<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::paginate(9);
        return view('website.agents', compact('agents'));
    }

    public function show($id)
    {
        // Assuming Agent has properties or User model is used as Agent
        $agent = Agent::findOrFail($id);
        return view('website.agent-profile', compact('agent'));
    }
}

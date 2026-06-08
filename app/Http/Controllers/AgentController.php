<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CommissionAgreement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    public function dashboard()
    {
        $agent = Auth::user();

        // Fetch agreements created by this agent
        $agreements = CommissionAgreement::where('agent_id', $agent->id)
            ->with('guide.guideProfile')
            ->orderBy('created_at', 'desc')
            ->get();

        // Fetch all guides to populate the dropdown for new agreements
        $guides = User::where('role', 'guide')->with('guideProfile')->get();

        return view('agent.dashboard', compact('agreements', 'guides'));
    }

    // Upfront Commission Agreement Submission (EI-03)
    public function createAgreement(Request $request)
    {
        $request->validate([
            'guide_id' => 'required|exists:users,id',
            'package_split_percentage' => 'required|numeric|min:0|max:100',
            'retail_commission_percentage' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        CommissionAgreement::create([
            'agent_id' => Auth::id(),
            'guide_id' => $request->guide_id,
            'package_split_percentage' => $request->package_split_percentage,
            'retail_commission_percentage' => $request->retail_commission_percentage,
            'status' => 'active',
            'notes' => $request->notes,
        ]);

        return redirect()->route('agent.dashboard')->with('success', 'Upfront Commission Agreement submitted and locked successfully!');
    }
}

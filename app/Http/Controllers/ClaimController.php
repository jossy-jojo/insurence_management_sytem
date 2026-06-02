<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Policy;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $claims = Claim::with('policy.client')->latest('claim_id')->paginate(10);
        return view('claims.index', compact('claims'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $policies = Policy::with('client')->orderBy('policy_id', 'desc')->get();
        return view('claims.create', compact('policies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'policy_id' => 'required|exists:policies,policy_id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);
        Claim::create($validated);
        return redirect()->route('claims.index')->with('success', 'Claim recorded successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function edit(Claim $claim)
    {
        $policies = Policy::with('client')->orderBy('policy_id', 'desc')->get();
        return view('claims.edit', compact('claim', 'policies'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Claim $claim)
    {
        $validated = $request->validate([
            'policy_id' => 'required|exists:policies,policy_id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);
        $claim->update($validated);
        return redirect()->route('claims.index')->with('success', 'Claim updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Claim  $claim
     * @return \Illuminate\Http\Response
     */
    public function destroy(Claim $claim)
    {
        $claim->delete();
        return redirect()->route('claims.index')->with('success', 'Claim deleted successfully.');
    }
}

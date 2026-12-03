<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\ItemReport;
use Illuminate\Http\Request;
use App\Models\User;

class ClaimController extends Controller
{
    // Display all claims
    public function index()
    {
        $claims = Claim::with(['user', 'itemReport'])->get();

        return view('claims.index', compact('claims'));
    }

    // Show form to create a claim
    public function create()
    {
        $itemReports = ItemReport::all();

        return view('claims.create', compact('itemReports'));
    }

    // Store a new claim
    public function store(Request $request)
    {
        $request->validate([
            'item_report_id' => 'required|exists:item_reports,id',
            'claim_description' => 'required|string',
        ]);

        Claim::create([
            'user_id' => User::firstOrFail()->id,
            'item_report_id' => $request->item_report_id,
            'claim_description' => $request->claim_description,
            'status' => 'Pending',
        ]);

        return redirect()->route('claims.index')
            ->with('success', 'Claim submitted successfully.');
    }

    // Display edit form
    public function edit($id)
    {
        $claim = Claim::findOrFail($id);
        $itemReports = ItemReport::all();

        return view('claims.edit', compact('claim', 'itemReports'));
    }

    // Update claim
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_report_id' => 'required|exists:item_reports,id',
            'claim_description' => 'required|string',
        ]);

        $claim = Claim::findOrFail($id);

        $claim->update([
            'item_report_id' => $request->item_report_id,
            'claim_description' => $request->claim_description,
        ]);

        return redirect()->route('claims.index')
            ->with('success', 'Claim updated successfully.');
    }
    // Delete claim
    public function destroy($id)
    {
        $claim = Claim::findOrFail($id);
        $claim->delete();

        return redirect()->route('claims.index')
            ->with('success', 'Claim deleted successfully.');
    }
}

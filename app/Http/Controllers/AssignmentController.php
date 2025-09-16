<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['asset', 'user'])->get();
        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $assets = Asset::where('status', 'available')->get();
        $users = User::all();
        return view('assignments.create', compact('assets', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'user_id' => 'required|exists:users,id',
            'assigned_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $assignment = Assignment::create($request->all());
        
        // Update asset status
        $asset = Asset::find($request->asset_id);
        $asset->status = 'assigned';
        $asset->save();

        return redirect()->route('assignments.index')
            ->with('success', 'Asset assigned successfully.');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['asset', 'user']);
        return view('assignments.show', compact('assignment'));
    }

    public function returnAsset(Assignment $assignment)
    {
        $assignment->return_date = now();
        $assignment->save();
        
        // Update asset status
        $asset = Asset::find($assignment->asset_id);
        $asset->status = 'available';
        $asset->save();

        return redirect()->route('assignments.index')
            ->with('success', 'Asset returned successfully.');
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment record deleted successfully.');
    }
}
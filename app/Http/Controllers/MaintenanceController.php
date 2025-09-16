<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Asset;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with('asset')->get();
        return view('maintenances.index', compact('maintenances'));
    }

public function create()
{
    $assets = Asset::all();
    return view('maintenances.create', compact('assets'));
}

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'status' => 'required|in:scheduled,in_progress,completed',
            'cost' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($request->all());
        
        // Update asset status if maintenance is scheduled
        if ($request->status != 'completed') {
            $asset = Asset::find($request->asset_id);
            $asset->status = 'under_maintenance';
            $asset->save();
        }

        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance scheduled successfully.');
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load('asset');
        return view('maintenances.show', compact('maintenance'));
    }

 public function edit($id)
{
    $maintenance = Maintenance::findOrFail($id);
    $assets = Asset::all();
    return view('maintenances.edit', compact('maintenance', 'assets'));
}


    public function update(Request $request, Maintenance $maintenance)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'status' => 'required|in:scheduled,in_progress,completed',
            'cost' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $maintenance->update($request->all());
        
        // Update asset status if maintenance is completed
        if ($request->status == 'completed') {
            $maintenance->completion_date = now();
            $maintenance->save();
            
            $asset = Asset::find($request->asset_id);
            $asset->status = 'available';
            $asset->save();
        }

        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance updated successfully.');
    }

    public function complete(Maintenance $maintenance)
    {
        $maintenance->status = 'completed';
        $maintenance->completion_date = now();
        $maintenance->save();
        
        // Update asset status
        $asset = Asset::find($maintenance->asset_id);
        $asset->status = 'available';
        $asset->save();

        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance marked as completed.');
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return redirect()->route('maintenances.index')
            ->with('success', 'Maintenance record deleted successfully.');
    }
}
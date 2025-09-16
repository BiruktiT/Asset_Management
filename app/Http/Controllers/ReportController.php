<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Assignment;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function assets()
    {
        $assets = Asset::with(['category', 'department'])->get();
        $totalAssets = $assets->count();
        $totalValue = $assets->sum('purchase_price');
        
        $statusCounts = [
            'available' => $assets->where('status', 'available')->count(),
            'assigned' => $assets->where('status', 'assigned')->count(),
            'under_maintenance' => $assets->where('status', 'under_maintenance')->count(),
            'retired' => $assets->where('status', 'retired')->count(),
        ];

        return view('reports.assets', compact('assets', 'totalAssets', 'totalValue', 'statusCounts'));
    }

    public function assignments()
    {
        $assignments = Assignment::with(['asset', 'user'])->get();
        $currentAssignments = $assignments->whereNull('return_date');
        $pastAssignments = $assignments->whereNotNull('return_date');

        return view('reports.assignments', compact('currentAssignments', 'pastAssignments'));
    }

    public function maintenances()
    {
        $maintenances = Maintenance::with('asset')->get();
        $scheduledMaintenances = $maintenances->where('status', 'scheduled');
        $inProgressMaintenances = $maintenances->where('status', 'in_progress');
        $completedMaintenances = $maintenances->where('status', 'completed');
        $totalCost = $completedMaintenances->sum('cost');

        return view('reports.maintenances', compact(
            'scheduledMaintenances', 
            'inProgressMaintenances', 
            'completedMaintenances',
            'totalCost'
        ));
    }
}
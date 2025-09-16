<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Assignment;
use App\Models\Maintenance;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalAssets = Asset::count();
        $availableAssets = Asset::where('status', 'available')->count();
        $assignedAssets = Asset::where('status', 'assigned')->count();
        $maintenanceAssets = Asset::where('status', 'under_maintenance')->count();
        $retiredAssets = Asset::where('status', 'retired')->count();
        
        $categories = Category::withCount('assets')->get();
        
        $recentAssignments = Assignment::with(['asset', 'user'])
            ->whereNull('return_date')
            ->orderBy('assigned_date', 'desc')
            ->take(5)
            ->get();
            
        $upcomingMaintenance = Maintenance::with('asset')
            ->where('status', '!=', 'completed')
            ->orderBy('scheduled_date', 'asc')
            ->take(5)
            ->get();

        return view('home', compact(
            'totalAssets', 
            'availableAssets', 
            'assignedAssets', 
            'maintenanceAssets',
            'retiredAssets',
            'categories',
            'recentAssignments',
            'upcomingMaintenance'
        ));
    }
}
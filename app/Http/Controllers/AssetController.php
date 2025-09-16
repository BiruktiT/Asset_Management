<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['category', 'department'])->paginate(10);
        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $categories = Category::all();
        $departments = Department::all();
        return view('assets.create', compact('categories', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'asset_tag' => 'required|string|unique:assets',
            'category_id' => 'required|exists:categories,id',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required|in:available,assigned,under_maintenance,retired',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('assets', 'public');
            $data['image'] = $imagePath;
        }

        Asset::create($data);

        return redirect()->route('assets.index')
            ->with('success', 'Asset created successfully.');
    }

    public function show($id)
    {
        $asset = Asset::with(['category', 'department', 'assignments.user', 'maintenances'])
                    ->findOrFail($id);
        return view('assets.show', compact('asset'));
    }

    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $categories = Category::all();
        $departments = Department::all();
        return view('assets.edit', compact('asset', 'categories', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'asset_tag' => 'required|string|unique:assets,asset_tag,' . $asset->id,
            'category_id' => 'required|exists:categories,id',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required|in:available,assigned,under_maintenance,retired',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($asset->image) {
                Storage::disk('public')->delete($asset->image);
            }
            
            $imagePath = $request->file('image')->store('assets', 'public');
            $data['image'] = $imagePath;
        }

        if ($request->has('remove_image')) {
            if ($asset->image) {
                Storage::disk('public')->delete($asset->image);
            }
            $data['image'] = null;
        }

        $asset->update($data);

        return redirect()->route('assets.index')
            ->with('success', 'Asset updated successfully.');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        
        if ($asset->image) {
            Storage::disk('public')->delete($asset->image);
        }
        
        $asset->delete();

        return redirect()->route('assets.index')
            ->with('success', 'Asset deleted successfully.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\GroundStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GroundStationController extends Controller
{
    public function index()
    {
        $groundStations = GroundStation::withCount('satellites')->latest()->paginate(10);
        return view('ground_stations.index', compact('groundStations'));
    }

    public function create()
    {
        return view('ground_stations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'altitude' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('ground_stations', 'public');
        }

        GroundStation::create($validated);

        return redirect()->route('ground-stations.index')
            ->with('success', 'Ground Station created successfully!');
    }

    public function show(GroundStation $groundStation)
    {
        $groundStation->load('satellites');
        return view('ground_stations.show', compact('groundStation'));
    }

    public function edit(GroundStation $groundStation)
    {
        return view('ground_stations.edit', compact('groundStation'));
    }

    public function update(Request $request, GroundStation $groundStation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'altitude' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            if ($groundStation->image && Storage::disk('public')->exists($groundStation->image)) {
                Storage::disk('public')->delete($groundStation->image);
            }
            $validated['image'] = $request->file('image')->store('ground_stations', 'public');
        }

        $groundStation->update($validated);

        return redirect()->route('ground-stations.index')
            ->with('success', 'Ground Station updated successfully!');
    }

    public function destroy(GroundStation $groundStation)
    {
        if ($groundStation->image && Storage::disk('public')->exists($groundStation->image)) {
            Storage::disk('public')->delete($groundStation->image);
        }

        $groundStation->delete();

        return redirect()->route('ground-stations.index')
            ->with('success', 'Ground Station deleted successfully!');
    }
}
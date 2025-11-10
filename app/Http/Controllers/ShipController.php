<?php

namespace App\Http\Controllers;

use App\Models\Ship;
use Illuminate\Http\Request;

class ShipController extends Controller
{
    public function index()
    {
        $ships = Ship::orderBy('name')->paginate(15);
        return view('ships.index', compact('ships'));
    }

    public function create()
    {
        return view('ships.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:200|unique:ships,registration_number',
            'capacity_in_tonnes' => 'nullable|numeric|min:0',
            'type' => 'nullable|in:cargo ship,passenger ship,military ship,icebreaker,fishing vessel,barge ship',
            'status' => 'nullable|in:active,under maintenance,decommissioned',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : true;

        Ship::create($data);

        return redirect()->route('ships.index')->with('success', 'Ship created.');
    }

    public function show(Ship $ship)
    {
        return view('ships.show', compact('ship'));
    }

    public function edit(Ship $ship)
    {
        return view('ships.edit', compact('ship'));
    }

    public function update(Request $request, Ship $ship)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:200|unique:ships,registration_number,' . $ship->id,
            'capacity_in_tonnes' => 'nullable|numeric|min:0',
            'type' => 'nullable|in:cargo ship,passenger ship,military ship,icebreaker,fishing vessel,barge ship',
            'status' => 'nullable|in:active,under maintenance,decommissioned',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : $ship->is_active;

        $ship->update($data);

        return redirect()->route('ships.index')->with('success', 'Ship updated.');
    }

    public function destroy(Ship $ship)
    {
        $ship->update(['is_active' => false]);

        return redirect()->route('ships.index')->with('success', 'Ship decommissioned.');
    }
}

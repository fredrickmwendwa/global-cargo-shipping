<?php

namespace App\Http\Controllers;

use App\Models\Crew;
use App\Models\Ship;
use Illuminate\Http\Request;

class CrewController extends Controller
{
    public function index()
    {
        $crew = Crew::with('ship')->orderBy('last_name')->paginate(15);
        return view('crew.index', compact('crew'));
    }

    public function create()
    {
        $ships = Ship::orderBy('name')->pluck('name','id');
        return view('crew.create', compact('ships'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ship_id' => 'nullable|exists:ships,id',
            'first_name' => 'required|string|max:150',
            'last_name' => 'required|string|max:150',
            'role' => 'nullable|string|max:100',
            'phone_number' => 'required|string|max:30|unique:crew,phone_number',
            'nationality' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : true;

        Crew::create($data);

        return redirect()->route('crew.index')->with('success', 'Crew member added.');
    }

    public function show(Crew $crew)
    {
        $crew->load('ship');
        return view('crew.show', compact('crew'));
    }

    public function edit(Crew $crew)
    {
        $ships = Ship::orderBy('name')->pluck('name','id');
        return view('crew.edit', compact('crew','ships'));
    }

    public function update(Request $request, Crew $crew)
    {
        $data = $request->validate([
            'ship_id' => 'nullable|exists:ships,id',
            'first_name' => 'required|string|max:150',
            'last_name' => 'required|string|max:150',
            'role' => 'nullable|string|max:100',
            'phone_number' => 'required|string|max:30|unique:crew,phone_number,' . $crew->id,
            'nationality' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : $crew->is_active;

        $crew->update($data);

        return redirect()->route('crew.index')->with('success', 'Crew updated.');
    }

    public function destroy(Crew $crew)
    {
        $crew->update(['is_active' => false]);

        return redirect()->route('crew.index')->with('success', 'Crew deactivated.');
    }
}

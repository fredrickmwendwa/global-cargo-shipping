<?php

namespace App\Http\Controllers;

use App\Models\Port;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function index()
    {
        $ports = Port::orderBy('country')->orderBy('name')->paginate(15);
        return view('ports.index', compact('ports'));
    }

    public function create()
    {
        return view('ports.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'port_type' => 'nullable|string|max:100',
            'coordinates' => 'nullable|string|max:50',
            'depth' => 'nullable|numeric|min:0',
            'docking_capacity' => 'nullable|integer|min:0',
            'max_vessel_size' => 'nullable|numeric|min:0',
            'security_level' => 'nullable|string|max:50',
            'customs_authorized' => 'sometimes|boolean',
            'operational_hours' => 'nullable|string|max:50',
            'port_manager' => 'nullable|string|max:255',
            'port_contact_info' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['customs_authorized'] = isset($data['customs_authorized']) ? (bool)$data['customs_authorized'] : false;
        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : true;

        Port::create($data);

        return redirect()->route('ports.index')->with('success', 'Port created.');
    }

    public function show(Port $port)
    {
        return view('ports.show', compact('port'));
    }

    public function edit(Port $port)
    {
        return view('ports.edit', compact('port'));
    }

    public function update(Request $request, Port $port)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'port_type' => 'nullable|string|max:100',
            'coordinates' => 'nullable|string|max:50',
            'depth' => 'nullable|numeric|min:0',
            'docking_capacity' => 'nullable|integer|min:0',
            'max_vessel_size' => 'nullable|numeric|min:0',
            'security_level' => 'nullable|string|max:50',
            'customs_authorized' => 'sometimes|boolean',
            'operational_hours' => 'nullable|string|max:50',
            'port_manager' => 'nullable|string|max:255',
            'port_contact_info' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['customs_authorized'] = isset($data['customs_authorized']) ? (bool)$data['customs_authorized'] : $port->customs_authorized;
        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : $port->is_active;

        $port->update($data);

        return redirect()->route('ports.index')->with('success', 'Port updated.');
    }

    public function destroy(Port $port)
    {
        $port->update(['is_active' => false]);

        return redirect()->route('ports.index')->with('success', 'Port deactivated.');
    }
}

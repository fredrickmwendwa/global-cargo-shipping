<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Client;
use Illuminate\Http\Request;

class CargoController extends Controller
{
    public function index()
    {
        $cargo = Cargo::with('client')->orderBy('id','desc')->paginate(15);
        return view('cargo.index', compact('cargo'));
    }

    public function create()
    {
        $clients = Client::orderBy('last_name')->pluck('first_name','id');
        return view('cargo.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => 'nullable|string',
            'weight' => 'required|numeric|min:0.01',
            'volume' => 'nullable|numeric|min:0',
            'client_id' => 'nullable|exists:clients,id',
            'cargo_type' => 'nullable|in:perishable,dangerous,general,other',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : true;

        Cargo::create($data);

        return redirect()->route('cargo.index')->with('success', 'Cargo created.');
    }

    public function show(Cargo $cargo)
    {
        $cargo->load('client');
        return view('cargo.show', compact('cargo'));
    }

    public function edit(Cargo $cargo)
    {
        $clients = Client::orderBy('last_name')->pluck('first_name','id');
        return view('cargo.edit', compact('cargo','clients'));
    }

    public function update(Request $request, Cargo $cargo)
    {
        $data = $request->validate([
            'description' => 'nullable|string',
            'weight' => 'required|numeric|min:0.01',
            'volume' => 'nullable|numeric|min:0',
            'client_id' => 'nullable|exists:clients,id',
            'cargo_type' => 'nullable|in:perishable,dangerous,general,other',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : $cargo->is_active;

        $cargo->update($data);

        return redirect()->route('cargo.index')->with('success', 'Cargo updated.');
    }

    public function destroy(Cargo $cargo)
    {
        $cargo->update(['is_active' => false]);

        return redirect()->route('cargo.index')->with('success', 'Cargo deactivated.');
    }
}

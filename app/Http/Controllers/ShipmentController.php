<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Cargo;
use App\Models\Ship;
use App\Models\Port;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['cargo','ship','originPort','destinationPort'])->orderBy('departure_date','desc')->paginate(15);
        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $cargo = Cargo::where('is_active', true)->orderBy('id','desc')->pluck('description','id');
        $ships = Ship::where('is_active', true)->orderBy('name')->pluck('name','id');
        $ports = Port::where('is_active', true)->orderBy('country')->orderBy('name')->pluck('name','id');

        return view('shipments.create', compact('cargo','ships','ports'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cargo_id' => 'nullable|exists:cargo,id',
            'ship_id' => 'nullable|exists:ships,id',
            'origin_port_id' => 'nullable|exists:ports,id',
            'destination_port_id' => 'nullable|exists:ports,id|different:origin_port_id',
            'departure_date' => 'nullable|date',
            'arrival_estimate' => 'nullable|date|after_or_equal:departure_date',
            'actual_arrival_date' => 'nullable|date',
            'status' => 'nullable|in:pending,in_transit,delivered,delayed,cancelled',
            'is_active' => 'sometimes|boolean',
        ]);

        // Basic capacity check example (optional): if you want strict enforcement uncomment
        /*
        if($data['ship_id'] && $data['cargo_id']){
            $ship = Ship::find($data['ship_id']);
            $cargo = Cargo::find($data['cargo_id']);
            if($ship && $cargo && $ship->capacity_in_tonnes !== null && $ship->capacity_in_tonnes < $cargo->weight){
                return back()->withErrors(['ship_id' => 'Selected ship cannot accommodate this cargo weight.'])->withInput();
            }
        }
        */

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : true;

        Shipment::create($data);

        return redirect()->route('shipments.index')->with('success', 'Shipment created.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['cargo','ship','originPort','destinationPort']);
        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        $cargo = Cargo::where('is_active', true)->orderBy('id','desc')->pluck('description','id');
        $ships = Ship::where('is_active', true)->orderBy('name')->pluck('name','id');
        $ports = Port::where('is_active', true)->orderBy('country')->orderBy('name')->pluck('name','id');

        return view('shipments.edit', compact('shipment','cargo','ships','ports'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'cargo_id' => 'nullable|exists:cargo,id',
            'ship_id' => 'nullable|exists:ships,id',
            'origin_port_id' => 'nullable|exists:ports,id',
            'destination_port_id' => 'nullable|exists:ports,id|different:origin_port_id',
            'departure_date' => 'nullable|date',
            'arrival_estimate' => 'nullable|date|after_or_equal:departure_date',
            'actual_arrival_date' => 'nullable|date',
            'status' => 'nullable|in:pending,in_transit,delivered,delayed,cancelled',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = isset($data['is_active']) ? (bool)$data['is_active'] : $shipment->is_active;

        $shipment->update($data);

        return redirect()->route('shipments.index')->with('success', 'Shipment updated.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->update(['is_active' => false]);

        return redirect()->route('shipments.index')->with('success', 'Shipment cancelled/deactivated.');
    }
}

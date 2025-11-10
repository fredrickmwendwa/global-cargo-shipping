<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('last_name')->paginate(15);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:150',
            'last_name' => 'required|string|max:150',
            'email_address' => 'nullable|email|max:150|unique:clients,email_address',
            'phone_number' => 'nullable|string|max:50|unique:clients,phone_number',
            'address' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Client created.');
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:150',
            'last_name' => 'required|string|max:150',
            'email_address' => 'nullable|email|max:150|unique:clients,email_address,' . $client->id,
            'phone_number' => 'nullable|string|max:50|unique:clients,phone_number,' . $client->id,
            'address' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        // Soft delete style: toggle is_active
        $client->update(['is_active' => false]);

        return redirect()->route('clients.index')->with('success', 'Client deactivated.');
    }
}

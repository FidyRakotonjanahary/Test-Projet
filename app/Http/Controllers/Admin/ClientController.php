<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreClientRequest;
use App\Http\Requests\Admin\UpdateClientRequest;
use App\Models\Client;
use App\Services\ClientService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientController extends Controller
{
    public function __construct(protected ClientService $clientService)
    {
    }

    public function index(Request $request)
    {
        return Inertia::render('Admin/Clients/Index', [
            'clients' => $this->clientService->getAll($request->all()),
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Clients/Form');
    }

    public function store(StoreClientRequest $request)
    {
        $this->clientService->store($request->validated());

        return redirect()->route('admin.clients.index')->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        return redirect()->route('admin.clients.edit', $client);
    }

    public function edit(Client $client)
    {
        return Inertia::render('Admin/Clients/Form', [
            'client' => $client,
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->clientService->update($client, $request->validated());

        return redirect()->route('admin.clients.index')->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client)
    {
        $this->clientService->delete($client);

        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé.');
    }
}

<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Pagination\LengthAwarePaginator;

class ClientService
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return Client::query()
            ->when($filters['search'] ?? null, fn($q, $search) => $q->search($search))
            ->when($filters['status'] ?? null, fn($q, $status) => $q->active($status === 'active'))
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    public function store(array $data): Client
    {
        return Client::create($data);
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);
        return $client;
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }
}

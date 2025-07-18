<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Clients;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientsController extends Controller
{
    public function index(Request $request)
    {
        $query = Clients::query();

        // Filtros
        $query->filter($request->only(['search', 'status']));

        // Ordenação
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['name', 'email', 'phone', 'birth_date', 'is_active', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Paginação
        $perPage = $request->get('per_page', 20);
        $clients = $query->paginate($perPage)->withQueryString();

        return Inertia::render('Clients/Index', [
            'clients' => $clients,
            'filters' => $request->only(['search', 'status', 'sort_by', 'sort_order', 'per_page']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Clients/Create');
    }

    public function store(StoreClientRequest $request)
    {
        // Admin pode criar sem reCAPTCHA, mas precisa passar o campo is_active
        $data = $request->validated();
        
        // Remove reCAPTCHA se estiver no array (admin não precisa)
        unset($data['g-recaptcha-response']);
        
        // Se não foi informado is_active, define como true (admin criando)
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        Clients::create($data);

        return redirect()->route('clients.index')
            ->with('success', 'Cliente criado com sucesso!');
    }

    public function show(Client $client)
    {
        return Inertia::render('Clients/Show', [
            'client' => $client
        ]);
    }

    public function edit(Clients $client)
    {
        return Inertia::render('Clients/Edit', [
            'client' => $client
        ]);
    }

    public function update(UpdateClientRequest $request, Clients $client)
    {
        $data = $request->validated();
        
        // Se não informou senha, remove do array
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $client->update($data);

        return redirect()->route('clients.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Clients $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Cliente excluído com sucesso!');
    }

    public function toggleStatus(Clients $client)
    {
        $client->update(['is_active' => !$client->is_active]);

        $status = $client->is_active ? 'ativado' : 'desativado';
        
        return redirect()->back()
            ->with('success', "Cliente {$status} com sucesso!");
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['exists:clients,id']
        ]);

        Clients::whereIn('id', $request->ids)->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Clientes excluídos com sucesso!');
    }

    private function validateRecaptcha($recaptchaResponse)
    {
        $secretKey = config('services.recaptcha.secret_key');
        
        $response = file_get_contents(
            "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptchaResponse}"
        );
        
        $responseData = json_decode($response);
        
        if (!$responseData->success) {
            throw new \Exception('reCAPTCHA validation failed');
        }
    }
}
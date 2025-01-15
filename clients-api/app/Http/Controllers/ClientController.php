<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Exibe a lista de clientes (pode retornar JSON ou view dependendo do tipo de requisição).
     */
    public function index(Request $request)
    {
        $query = Client::query();

        // Aplicar filtros, se necessário
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%");
        }

        // Aplicar ordenação
        $sortBy = $request->get('sort_by', 'name'); // Padrão: ordenar por 'name'
        $order = $request->get('order', 'asc');    // Padrão: ordem crescente

        // Garantir que o sort_by seja um campo válido
        if (in_array($sortBy, ['name', 'email', 'is_active'])) {
            $query->orderBy($sortBy, $order);
        }

        $perPage = request('per_page', 10); // Padrão para 10 itens por página
        $clients = Client::paginate($perPage);

        // Verificar se a requisição é para API ou View
        if ($request->wantsJson()) {
            return response()->json($clients); // Retorna como JSON para a API
        }

        return view('clients.index', compact('clients')); // Retorna a view para a aplicação web
    }

    /**
     * Armazena um novo cliente no banco de dados.
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients',
            'password' => 'required|string|min:6|confirmed',
            'is_active' => 'required|boolean',
        ];

        // Adiciona o reCAPTCHA apenas para usuários não autenticados
        if (!auth()->check()) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        $request->validate($rules);

        // Criação do cliente
        $client = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'is_active' => $request->is_active,
        ]);

        // Se for API, retorna JSON
        if ($request->wantsJson()) {
            return response()->json($client, 201); // Retorna o novo cliente com status 201
        }

        // Redireciona para a view na aplicação web
        return redirect()->route('clients.index')->with('success', 'Cliente criado com sucesso!');
    }

    /**
     * Atualiza os dados de um cliente.
     */
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
        ]);

        $client->update($request->all());

        // Se for API, retorna o cliente atualizado em JSON
        if ($request->wantsJson()) {
            return response()->json($client);
        }

        return redirect()->route('clients.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    /**
     * Exclui um cliente.
     */
    public function destroy(Client $client)
    {
        $client->delete();

        // Se for API, retorna JSON com sucesso
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Cliente excluído com sucesso.']);
        }

        return redirect()->route('clients.index')->with('success', 'Cliente excluído com sucesso!');
    }

    /**
     * Deleção em massa de clientes
     */
    public function massDelete(Request $request)
    {
        $ids = $request->ids;

        if (!is_array($ids) || empty($ids)) {
            return response()->json(['error' => 'Nenhum cliente selecionado para exclusão.'], 400);
        }

        Client::whereIn('id', $ids)->delete();  // Certifique-se de que o método delete() funciona com os ids fornecidos

        // Se for API, retorna JSON com sucesso
        return response()->json(['message' => 'Clientes excluídos com sucesso.']);
    }
}

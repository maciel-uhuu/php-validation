<?php

namespace App\Http\Controllers;

use App\Models\Clients;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with statistics.
     */
    public function index(): Response
    {
        // Estatísticas de clientes
        $stats = [
            'total_clients' => Clients::count(),
            'active_clients' => Clients::where('is_active', true)->count(),
            'pending_clients' => Clients::where('is_active', false)->count(),
            'today_clients' => Clients::whereDate('created_at', today())->count(),
        ];
        
        // Clientes recentes (últimos 5)
        $recentClients = Clients::latest()->take(5)->get()->map(function ($client) {
            return [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'created_at' => $client->created_at->format('d/m/Y H:i'),
                'is_active' => $client->is_active,
            ];
        });
        
        // Dados do usuário logado
        $user = Auth::user();
        
        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentClients' => $recentClients,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}

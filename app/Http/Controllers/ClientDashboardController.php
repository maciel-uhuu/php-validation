<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class ClientDashboardController extends Controller
{
    /**
     * Display the client dashboard.
     */
    public function index(): Response
    {
        \Log::info('ClientDashboardController::index called');
        
        $client = Auth::guard('client')->user();
        
        if (!$client) {
            \Log::error('No authenticated client found in ClientDashboardController');
            return redirect()->route('login');
        }
        
        \Log::info('Client dashboard - User: ' . $client->email . ', Type: ' . get_class($client));
        
        $clientData = [
            'name' => $client->name,
            'email' => $client->email,
            'phone' => $client->phone,
            'is_active' => $client->is_active,
            'created_at' => $client->created_at->format('d/m/Y'),
        ];
        
        \Log::info('Rendering Client/Dashboard with data: ' . json_encode($clientData));
        
        return Inertia::render('Client/Dashboard', [
            'client' => $clientData
        ]);
    }
}

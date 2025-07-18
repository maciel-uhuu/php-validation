<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class ClientProfileController extends Controller
{
    /**
     * Display the client's profile.
     */
    public function show(): Response
    {
        $client = Auth::guard('client')->user();
        
        return Inertia::render('Client/Profile/Show', [
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'phone' => $client->phone,
                'birth_date' => $client->birth_date,
                'address' => $client->address,
                'is_active' => $client->is_active,
                'created_at' => $client->created_at->format('d/m/Y H:i'),
                'updated_at' => $client->updated_at->format('d/m/Y H:i'),
            ]
        ]);
    }

    /**
     * Show the form for editing the client's profile.
     */
    public function edit(): Response
    {
        $client = Auth::guard('client')->user();
        
        return Inertia::render('Client/Profile/Edit', [
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'phone' => $client->phone,
                'birth_date' => $client->birth_date,
                'address' => $client->address,
            ]
        ]);
    }

    /**
     * Update the client's profile.
     */
    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clients,email,' . $client->id,
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = $request->only(['name', 'email', 'phone', 'birth_date', 'address']);
        
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $client->update($updateData);

        return redirect()->route('client.profile.show')
            ->with('success', 'Perfil atualizado com sucesso!');
    }
}

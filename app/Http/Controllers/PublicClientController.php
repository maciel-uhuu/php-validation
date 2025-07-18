<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Models\Clients;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicClientController extends Controller
{
    public function create()
    {
        $siteKeyRecaptcha = config('services.recaptcha.site_key');

        return Inertia::render('Public/Clients/Register', [
            'siteKeyRecaptcha' => $siteKeyRecaptcha,
        ]);
    }

    public function store(StoreClientRequest $request)
    {
        // Verificar reCAPTCHA
        $this->validateRecaptcha($request->input('g-recaptcha-response'));

        $client = Clients::create($request->validated());

        return redirect()->route('client.register.success')
            ->with('client_name', $client->name);
    }

    public function success()
    {
        return Inertia::render('Public/Clients/Success', [
            'client_name' => session('client_name')
        ]);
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
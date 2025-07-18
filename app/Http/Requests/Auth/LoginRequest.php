<?php

namespace App\Http\Requests\Auth;

use App\Models\Client;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');
        $remember = $this->boolean('remember');

        // Tenta cada guard e valida o usuário autenticado
        $authenticatedUser = $this->attemptAuthentication($credentials, $remember);
        
        if ($authenticatedUser) {
            $this->validateAuthenticatedUser($authenticatedUser);
            RateLimiter::clear($this->throttleKey());
            return;
        }

        // Se chegou aqui, falhou em todos os guards
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    /**
     * Tenta autenticação em todos os guards disponíveis
     */
    private function attemptAuthentication(array $credentials, bool $remember)
    {
        // Define a ordem de prioridade dos guards
        $guards = ['web', 'client'];

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->attempt($credentials, $remember)) {
                return Auth::guard($guard)->user();
            }
        }

        return null;
    }

    /**
     * Valida se o usuário autenticado pode acessar o sistema 
     */
    private function validateAuthenticatedUser($user): void
    {
        if ($user instanceof Client) {
            if (!$user->canLogin()) {
                Auth::guard('client')->logout();
                
                throw ValidationException::withMessages([
                    'email' => $user->getLoginErrorMessage(),
                ]);
            }
        }
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
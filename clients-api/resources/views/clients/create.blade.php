@extends('layouts.app')

@section('title', 'Criar Cliente')

@section('content')
    <h1 class="my-4">Criar Cliente</h1>
    <form id="create-client-form" action="{{ route('clients.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3 position-relative">
            <label for="password" class="form-label">Senha</label>
            <div class="input-group">
                <input type="password" id="password" name="password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <div class="mb-3 position-relative">
            <label for="password_confirmation" class="form-label">Confirmar Senha</label>
            <div class="input-group">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password_confirmation">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <small id="password-match-message" class="text-danger" style="display: none;">As senhas não correspondem.</small>
        </div>
        <div class="mb-3">
            <label for="is_active" class="form-label">Ativo</label>
            <select id="is_active" name="is_active" class="form-select" required>
                <option value="1" selected>Sim</option>
                <option value="0">Não</option>
            </select>
        </div>
        @if (!auth()->check())
            <div class="mb-3">
                {!! NoCaptcha::renderJs() !!}
                {!! NoCaptcha::display() !!}
            </div>
        @endif

        <button type="submit" id="submit-button" class="btn btn-primary" disabled>Criar</button>
    </form>

    <script>
        // Alternar visualização da senha
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const target = document.querySelector(this.dataset.target);
                const type = target.getAttribute('type') === 'password' ? 'text' : 'password';
                target.setAttribute('type', type);

                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });
        });

        // Validação em tempo real para correspondência de senha
        const password = document.getElementById('password');
        const passwordConfirmation = document.getElementById('password_confirmation');
        const passwordMatchMessage = document.getElementById('password-match-message');
        const submitButton = document.getElementById('submit-button');

        function validatePasswords() {
            if (password.value === passwordConfirmation.value) {
                passwordMatchMessage.style.display = 'none';
                submitButton.disabled = false;
            } else {
                passwordMatchMessage.style.display = 'block';
                submitButton.disabled = true;
            }
        }

        password.addEventListener('input', validatePasswords);
        passwordConfirmation.addEventListener('input', validatePasswords);
    </script>
@endsection

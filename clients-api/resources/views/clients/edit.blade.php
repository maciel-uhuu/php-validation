@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
    <h1 class="my-4">Editar Cliente</h1>
    <form id="edit-client-form">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name" value="{{ $client->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ $client->email }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="is_active" class="form-label">Status</label>
            <select id="is_active" name="is_active" class="form-select" required>
                <option value="1" {{ $client->is_active ? 'selected' : '' }}>Ativo</option>
                <option value="0" {{ !$client->is_active ? 'selected' : '' }}>Inativo</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>

    <script>
        document.getElementById('edit-client-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            axios.put(`/api/clients/{{ $client->id }}`, {
                name: formData.get('name'),
                email: formData.get('email'),
                is_active: formData.get('is_active'),
            })
                .then(() => {
                    alert('Cliente atualizado com sucesso!');
                    window.location.href = '/';
                })
                .catch(error => {
                    console.error(error);
                    alert('Erro ao atualizar cliente');
                });
        });
    </script>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">

    <div class="flex justify-end items-center mb-6 space-x-4">
        <span class="text-lg font-semibold">
            {{ auth()->user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                Sair
            </button>
        </form>
    </div>

    <h1 class="text-2xl font-bold mb-6">Gerenciar Usuários</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    @if(session('info'))
        <div class="bg-blue-100 text-blue-800 p-3 rounded mb-4">
            {{ session('info') }}
        </div>
    @endif

    <form action="{{ route('users.delete-multiple') }}" method="POST">
        @csrf
        @method('DELETE')

        <div class="mb-4 flex justify-end items-center space-x-4">
            <div>
                <label for="perPage" class="mr-2 font-semibold">Exibir:</label>
                <select name="perPage" id="perPage" onchange="this.form.submit()" class="border px-2 py-1 rounded">
                    @foreach([5, 10, 25, 50, 100] as $size)
                        <option value="{{ $size }}" {{ request('perPage', 10) == $size ? 'selected' : '' }}>
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                desativar Selecionados
            </button>
        </div>

        <table class="min-w-full bg-white shadow rounded">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">
                        <input type="checkbox" onclick="toggleSelectAll(this)">
                    </th>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Nome</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Telefone</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="{{ $user->deleted_at ? 'bg-gray-100 text-gray-500' : '' }}">
                        <td class="px-4 py-2 border text-center">
                            <input type="checkbox" name="users[]" value="{{ $user->id }}">
                        </td>
                        <td class="px-4 py-2 border">{{ $user->id }}</td>
                        <td class="px-4 py-2 border">{{ $user->name }}</td>
                        <td class="px-4 py-2 border">{{ $user->email }}</td>
                        <td class="px-4 py-2 border">{{ $user->phone ?? '-' }}</td>
                        <td class="px-4 py-2 border">
                            {{ $user->deleted_at ? 'Inativo' : 'Ativo' }}
                        </td>
                        <td class="px-4 py-2 border space-x-2">
                            @if(!$user->deleted_at)
                                <a href="{{ route('users.edit', $user->id) }}"  
                                   class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                    Editar
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition"
                                            onclick="return confirm('Tem certeza que deseja desativar este usuário?')">
                                        desativar
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('users.restore', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                                        Ativar
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-2 border text-center">Nenhum usuário encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </form>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>

<script>
    function toggleSelectAll(source) {
        const checkboxes = document.querySelectorAll('input[name="users[]"]');
        checkboxes.forEach(cb => cb.checked = source.checked);
    }
</script>
@endsection

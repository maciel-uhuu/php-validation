@extends('layouts.app')

@section('title', 'Lista de Clientes')

@section('content')
    <h1 class="my-4">Lista de Clientes</h1>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <input type="text" id="search" class="form-control w-50" placeholder="Pesquisar por nome ou email">
        <div>
            <button class="btn btn-primary ms-2" onclick="window.location.href='{{ route('clients.create') }}'">Criar Novo Cliente</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th>
                    <input type="checkbox" id="select-all" onclick="toggleSelectAll()">
                </th>
                <th>
                    <a href="?sort_by=name&order={{ request('order') === 'asc' ? 'desc' : 'asc' }}" class="text-white text-decoration-none">
                        Nome
                        @if (request('sort_by') === 'name')
                            <i class="bi bi-chevron-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="?sort_by=email&order={{ request('order') === 'asc' ? 'desc' : 'asc' }}" class="text-white text-decoration-none">
                        Email
                        @if (request('sort_by') === 'email')
                            <i class="bi bi-chevron-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="?sort_by=is_active&order={{ request('order') === 'asc' ? 'desc' : 'asc' }}" class="text-white text-decoration-none">
                        Status
                        @if (request('sort_by') === 'is_active')
                            <i class="bi bi-chevron-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </a>
                </th>
                <th>Ações</th>
            </tr>
            </thead>
            <tbody id="clients-table">
            @forelse ($clients as $client)
                <tr>
                    <td><input type="checkbox" class="client-checkbox" value="{{ $client->id }}"></td>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>
                        @if ($client->is_active)
                            <span class="text-success"><i class="bi bi-circle-fill"></i> Ativo</span>
                        @else
                            <span class="text-danger"><i class="bi bi-circle-fill"></i> Inativo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                        <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $client->id }}, '{{ $client->name }}')">
                            <i class="bi bi-trash"></i> Excluir
                        </button>
                    </td>
                </tr>
            @empty
                <tr id="no-results">
                    <td colspan="5" class="text-center">Nenhum cliente encontrado.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- Exibir a quantidade de itens por página ao lado da paginação -->
    <div id="pagination" class="d-flex justify-content-between align-items-center mt-3">
        <div>
            <label for="items-per-page" class="form-label">Itens por página:</label>
            <select id="items-per-page" class="form-select d-inline-block" style="width: auto;" onchange="changeItemsPerPage()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            </select>
        </div>

        <!-- Paginação -->
        <div>
            {{ $clients->appends(['per_page' => request('per_page')])->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- Modal de Confirmação de Deleção Individual -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmação de Exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Você tem certeza de que deseja excluir o cliente <strong id="client-name"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form id="delete-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Função para alterar o número de itens por página
        function changeItemsPerPage() {
            const perPage = document.getElementById('items-per-page').value;
            const currentUrl = window.location.href.split('?')[0];
            window.location.href = `${currentUrl}?per_page=${perPage}`;
        }

        // Função para abrir o modal de exclusão individual
        function confirmDelete(clientId, clientName) {
            document.getElementById('client-name').textContent = clientName;
            document.getElementById('delete-form').action = `/clients/${clientId}`;
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }

        // Função para alternar a seleção de todos os checkboxes
        function toggleSelectAll() {
            const isChecked = document.getElementById('select-all').checked;
            const checkboxes = document.querySelectorAll('.client-checkbox');
            checkboxes.forEach(checkbox => checkbox.checked = isChecked);
            toggleMassDeleteButton();
        }

        // Função para habilitar ou desabilitar o botão de deleção em massa
        function toggleMassDeleteButton() {
            const selectedCheckboxes = document.querySelectorAll('.client-checkbox:checked');
            const massDeleteButton = document.getElementById('mass-delete-btn');
            massDeleteButton.disabled = selectedCheckboxes.length === 0;
        }

        // Função para abrir o modal de deleção em massa
        function confirmMassDelete() {
            const selectedIds = [];
            const selectedCheckboxes = document.querySelectorAll('.client-checkbox:checked');
            selectedCheckboxes.forEach(checkbox => {
                selectedIds.push(checkbox.value);
            });

            if (selectedIds.length > 0) {
                const deleteForm = document.getElementById('delete-mass-form');
                deleteForm.action = `/clients/mass-delete`;
                document.getElementById('delete-mass-ids').value = selectedIds.join(',');
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteMassModal'));
                deleteModal.show();
            }
        }

        // Busca dinâmica no front-end
        document.getElementById('search').addEventListener('input', function () {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#clients-table tr');
            const noResults = document.getElementById('no-results');

            let hasResults = false;

            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase();
                const email = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase();

                if (name?.includes(query) || email?.includes(query)) {
                    row.style.display = '';
                    hasResults = true;
                } else {
                    row.style.display = 'none';
                }
            });

            // Gerenciar mensagem "Nenhum cliente encontrado"
            if (!hasResults) {
                if (!noResults) {
                    const tr = document.createElement('tr');
                    tr.id = 'no-results';
                    tr.innerHTML = `<td colspan="5" class="text-center">Nenhum cliente encontrado.</td>`;
                    document.getElementById('clients-table').appendChild(tr);
                }
            } else if (noResults) {
                noResults.remove();
            }
        });
    </script>
@endsection

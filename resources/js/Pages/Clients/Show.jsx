import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';

export default function Show({ auth, client }) {
    const handleToggleStatus = () => {
        if (confirm(`Deseja ${client.is_active ? 'desativar' : 'ativar'} este cliente?`)) {
            router.patch(route('clients.toggle-status', client.id));
        }
    };

    const handleDelete = () => {
        if (confirm('Tem certeza que deseja excluir este cliente?')) {
            router.delete(route('clients.destroy', client.id));
        }
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Detalhes do Cliente</h2>}
        >
            <Head title={`Cliente: ${client.name}`} />

            <div className="py-12">
                <div className="max-w-2xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <div className="mb-6 flex justify-between items-center">
                                <Link
                                    href={route('clients.index')}
                                    className="text-blue-600 hover:text-blue-900"
                                >
                                    ← Voltar para lista
                                </Link>

                                <div className="flex gap-2">
                                    <Link
                                        href={route('clients.edit', client.id)}
                                        className="bg-indigo-500 hover:bg-indigo-700 text-white px-4 py-2 rounded"
                                    >
                                        Editar
                                    </Link>
                                    <button
                                        onClick={handleToggleStatus}
                                        className={`px-4 py-2 rounded text-white ${
                                            client.is_active 
                                                ? 'bg-orange-500 hover:bg-orange-700' 
                                                : 'bg-green-500 hover:bg-green-700'
                                        }`}
                                    >
                                        {client.is_active ? 'Desativar' : 'Ativar'}
                                    </button>
                                    <button
                                        onClick={handleDelete}
                                        className="bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded"
                                    >
                                        Excluir
                                    </button>
                                </div>
                            </div>

                            <div className="space-y-6">
                                <div className="bg-gray-50 p-4 rounded-lg">
                                    <h3 className="text-lg font-semibold mb-4">Informações Pessoais</h3>
                                    
                                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Nome</label>
                                            <p className="mt-1 text-sm text-gray-900">{client.name}</p>
                                        </div>

                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Email</label>
                                            <p className="mt-1 text-sm text-gray-900">{client.email}</p>
                                        </div>

                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Telefone</label>
                                            <p className="mt-1 text-sm text-gray-900">{client.phone}</p>
                                        </div>

                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Data de Nascimento</label>
                                            <p className="mt-1 text-sm text-gray-900">
                                                {new Date(client.birth_date).toLocaleDateString('pt-BR')}
                                            </p>
                                        </div>

                                        <div className="md:col-span-2">
                                            <label className="block text-sm font-medium text-gray-700">Endereço</label>
                                            <p className="mt-1 text-sm text-gray-900">
                                                {client.address || 'Não informado'}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div className="bg-gray-50 p-4 rounded-lg">
                                    <h3 className="text-lg font-semibold mb-4">Status da Conta</h3>
                                    
                                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Status</label>
                                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                client.is_active 
                                                    ? 'bg-green-100 text-green-800' 
                                                    : 'bg-red-100 text-red-800'
                                            }`}>
                                                {client.is_active ? 'Ativo' : 'Inativo'}
                                            </span>
                                        </div>

                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Email Verificado</label>
                                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                client.email_verified_at 
                                                    ? 'bg-green-100 text-green-800' 
                                                    : 'bg-yellow-100 text-yellow-800'
                                            }`}>
                                                {client.email_verified_at ? 'Verificado' : 'Pendente'}
                                            </span>
                                        </div>

                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Cadastrado em</label>
                                            <p className="mt-1 text-sm text-gray-900">
                                                {new Date(client.created_at).toLocaleDateString('pt-BR')} às{' '}
                                                {new Date(client.created_at).toLocaleTimeString('pt-BR')}
                                            </p>
                                        </div>

                                        <div>
                                            <label className="block text-sm font-medium text-gray-700">Última atualização</label>
                                            <p className="mt-1 text-sm text-gray-900">
                                                {new Date(client.updated_at).toLocaleDateString('pt-BR')} às{' '}
                                                {new Date(client.updated_at).toLocaleTimeString('pt-BR')}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
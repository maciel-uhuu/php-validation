import ResponsiveNavLink from '@/Components/ResponsiveNavLink';
import { Head, Link } from '@inertiajs/react';
import ClientHeader from './Header';

export default function ClientDashboard({ auth, client }) {
    return (
        <div>
            <ClientHeader />
            <Head title="Dashboard do Cliente" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {/* Mensagem de boas-vindas */}
                    <div className="bg-gradient-to-r from-blue-500 to-purple-600 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6 text-white">
                            <div className="flex items-center">
                                <div className="flex-shrink-0">
                                    <svg className="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div className="ml-4">
                                    <h1 className="text-2xl font-bold">
                                        Seja bem-vindo(a), {client.name}!
                                    </h1>
                                    <p className="text-blue-100 mt-2">
                                        Estamos felizes em tê-lo(a) conosco. Aqui você pode gerenciar suas informações e acompanhar seus dados.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>



                    {/* Informações do cliente */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <h3 className="text-lg font-semibold mb-4">Suas Informações</h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Nome Completo
                                    </label>
                                    <p className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">
                                        {client.name}
                                    </p>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Email
                                    </label>
                                    <p className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">
                                        {client.email}
                                    </p>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Telefone
                                    </label>
                                    <p className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">
                                        {client.phone}
                                    </p>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-1">
                                        Cadastrado em
                                    </label>
                                    <p className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">
                                        {client.created_at}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Ações rápidas */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                        <div className="p-6 text-gray-900">
                            <h3 className="text-lg font-semibold mb-4">Ações Rápidas</h3>
                            <div className="grid grid-cols-1 md:grid-cols-5 gap-4">
                                <Link
                                    href={route('client.profile.show')}
                                    className="p-4 bg-gray-400/10 rounded-lg text-center hover:bg-gray-100 transition-colors cursor-pointer"
                                >
                                    <svg className="mx-auto h-8 w-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <p className="text-sm font-medium text-gray-900">Ver Perfil</p>
                                    <p className="text-xs text-gray-600">Visualizar suas informações</p>
                                </Link>
                                <Link
                                    href={route('client.profile.edit')}
                                    className="p-4 bg-gray-400/10 rounded-lg text-center hover:bg-gray-100 transition-colors cursor-pointer"
                                >
                                    <svg className="mx-auto h-8 w-8 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    <p className="text-sm font-medium text-gray-900">Editar Perfil</p>
                                    <p className="text-xs text-gray-600">Atualizar suas informações</p>
                                </Link>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

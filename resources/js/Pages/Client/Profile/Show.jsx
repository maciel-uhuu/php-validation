import Dropdown from '@/Components/Dropdown';
import NavLink from '@/Components/NavLink';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import ClientHeader from '../Header';

export default function ClientProfileShow({ auth, client }) {
    return (
        <div>
            <ClientHeader />


            <Head title="Meu Perfil" />

            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">


                            {/* Informações do perfil */}
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h3 className="text-lg font-semibold text-gray-900 mb-4">Informações Pessoais</h3>
                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                                Nome Completo
                                            </label>
                                            <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border">
                                                {client.name}
                                            </div>
                                        </div>
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                                Data de Nascimento
                                            </label>
                                            <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border">
                                                {new Date(client.birth_date).toLocaleDateString('pt-BR')}
                                            </div>
                                        </div>
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                                Telefone
                                            </label>
                                            <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border">
                                                {client.phone}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h3 className="text-lg font-semibold text-gray-900 mb-4">Contato</h3>
                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                                Email
                                            </label>
                                            <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border">
                                                {client.email}
                                            </div>
                                        </div>
                                        <div>
                                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                                Endereço
                                            </label>
                                            <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border min-h-[40px]">
                                                {client.address || 'Não informado'}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Informações da conta */}
                            <div className="mt-8 pt-6 border-t border-gray-200">
                                <h3 className="text-lg font-semibold text-gray-900 mb-4">Informações da Conta</h3>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                            Cadastrado em
                                        </label>
                                        <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border">
                                            {client.created_at}
                                        </div>
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                            Última atualização
                                        </label>
                                        <div className="text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md border">
                                            {client.updated_at}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Ações */}
                            <div className="mt-8 flex flex-col sm:flex-row gap-4">
                                <Link
                                    href={route('client.profile.edit')}
                                    className="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
                                >
                                    <svg className="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Editar Perfil
                                </Link>
                                <Link
                                    href={route('client.dashboard')}
                                    className="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150"
                                >
                                    <svg className="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                    Voltar ao Dashboard
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

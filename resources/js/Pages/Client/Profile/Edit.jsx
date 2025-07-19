import ClientForm from '@/Components/ClientForm';
import { Head, Link, useForm } from '@inertiajs/react';
import ClientHeader from '../Header';

export default function ClientProfileEdit({ auth, client }) {
    const { data, setData, patch, processing, errors, reset } = useForm({
        name: client.name || '',
        email: client.email || '',
        phone: client.phone || '',
        birth_date: client.birth_date || '',
        address: client.address || '',
        password: '',
        password_confirmation: '',
    });

    const submit = (e) => {
        e.preventDefault();

        patch(route('client.profile.update'), {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <div>
            <ClientHeader />
            <Head title="Editar Perfil" />
            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <ClientForm
                                data={data}
                                setData={setData}
                                processing={processing}
                                errors={errors}
                                onSubmit={submit}
                                submitButtonText="Salvar Alterações"
                                showIsActiveField={false}
                                passwordRequired={false}
                                passwordOptionalText="Deixe em branco para manter a senha atual"
                                formLayout="grid"
                            >
                                <div className="flex items-center justify-start pt-6">
                                    <Link
                                        href={route('client.profile.show')}
                                        className="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150"
                                    >
                                        Cancelar
                                    </Link>
                                </div>
                            </ClientForm>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import ClientForm from '@/Components/ClientForm';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Edit({ auth, client }) {
    const { data, setData, patch, processing, errors, reset } = useForm({
        name: client.name,
        email: client.email,
        phone: client.phone,
        birth_date: client.birth_date,
        address: client.address || '',
        is_active: client.is_active,
        password: '',
        password_confirmation: '',
    });

    const submit = (e) => {
        e.preventDefault();

        patch(route('clients.update', client.id), {
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Editar Cliente</h2>}
        >
            <Head title="Editar Cliente" />

            <div className="py-12">
                <div className="max-w-2xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <div className="mb-4">
                                <Link
                                    href={route('clients.index')}
                                    className="text-blue-600 hover:text-blue-900"
                                >
                                    ← Voltar para lista
                                </Link>
                            </div>

                            <ClientForm
                                data={data}
                                setData={setData}
                                processing={processing}
                                errors={errors}
                                onSubmit={submit}
                                submitButtonText="Atualizar"
                                showIsActiveField={true}
                                passwordRequired={false}
                                passwordOptionalText="Deixe em branco para manter a senha atual"
                                formLayout="single"
                            >
                                <div className="flex items-center justify-start gap-4">
                                    <Link
                                        href={route('clients.index')}
                                        className="text-gray-600 hover:text-gray-900"
                                    >
                                        Cancelar
                                    </Link>
                                </div>
                            </ClientForm>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
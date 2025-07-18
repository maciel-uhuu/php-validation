import GuestLayout from '@/Layouts/GuestLayout';
import ClientForm from '@/Components/ClientForm';
import { Head, Link, useForm } from '@inertiajs/react';

export default function ClientRegister(props) {
    const siteKeyRecaptcha = props.siteKeyRecaptcha;
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        phone: '',
        birth_date: '',
        address: '',
        password: '',
        password_confirmation: '',
        'g-recaptcha-response': '',
    });

    const submit = (e) => {
        e.preventDefault();
        
        // Capturar resposta do reCAPTCHA
        let recaptchaResponse = '';
        if (window.grecaptcha) {
            recaptchaResponse = window.grecaptcha.getResponse();
        }
        
        if (!recaptchaResponse) {
            alert('Por favor, complete o reCAPTCHA antes de continuar.');
            return;
        }

        // ATUALIZAR O ESTADO PRIMEIRO, DEPOIS ENVIAR
        setData('g-recaptcha-response', recaptchaResponse);
        
        // Aguardar o estado atualizar e DEPOIS enviar
        setTimeout(() => {
            post(route('client.store'), {
                onFinish: () => {
                    reset('password', 'password_confirmation');
                    if (window.grecaptcha) {
                        window.grecaptcha.reset();
                    }
                },
            });
        }, 100);
    };

    return (
        <GuestLayout>
            <Head title="Cadastro de Cliente" />

            <div className="mb-4 text-sm text-gray-600">
                Cadastre-se como cliente.
            </div>

            <ClientForm
                data={data}
                setData={setData}
                processing={processing}
                errors={errors}
                onSubmit={submit}
                submitButtonText="Cadastrar"
                showRecaptcha={true}
                siteKeyRecaptcha={siteKeyRecaptcha}
                showIsActiveField={false}
                passwordRequired={true}
                formLayout="single"
            >
                <div className="flex items-center justify-start gap-4">
                    <Link
                        href={route('login')}
                        className="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        Já tem conta? Faça login
                    </Link>
                </div>
            </ClientForm>
        </GuestLayout>
    );
}
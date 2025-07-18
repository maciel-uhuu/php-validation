import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { useEffect, useRef } from 'react';

export default function ClientForm({ 
    data, 
    setData, 
    processing, 
    errors, 
    onSubmit,
    submitButtonText = 'Salvar',
    showRecaptcha = false,
    siteKeyRecaptcha = null,
    showIsActiveField = false,
    passwordRequired = false,
    passwordOptionalText = null,
    formLayout = 'single', // 'single' or 'grid'
    children // Para campos adicionais ou customizações
}) {
    const recaptchaRef = useRef(null);

    useEffect(() => {
        if (!showRecaptcha || !siteKeyRecaptcha) return;

        window.handleRecaptcha = (token) => {
            setData('g-recaptcha-response', token);
        };

        const script = document.createElement('script');
        script.src = 'https://www.google.com/recaptcha/api.js';
        script.async = true;
        script.defer = true;
        document.head.appendChild(script);

        // Limpeza: remove o script e a função de callback global
        return () => {
            if (document.head.contains(script)) {
                document.head.removeChild(script);
            }
            delete window.handleRecaptcha;
        };
    }, [showRecaptcha, siteKeyRecaptcha]);

    const handleSubmit = (e) => {
        e.preventDefault();

        if (showRecaptcha && !data['g-recaptcha-response']) {
            alert('Por favor, complete o reCAPTCHA');
            return;
        }

        onSubmit(e);
    };

    const renderFormFields = () => {
        if (formLayout === 'grid') {
            return (
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div className="space-y-4">
                        <h3 className="text-lg font-semibold text-gray-900 mb-4">Informações Pessoais</h3>
                        
                        <div>
                            <InputLabel htmlFor="name" value="Nome Completo" />
                            <TextInput
                                id="name"
                                name="name"
                                value={data.name}
                                className="mt-1 block w-full"
                                autoComplete="name"
                                isFocused={true}
                                onChange={(e) => setData('name', e.target.value)}
                                required
                            />
                            <InputError message={errors.name} className="mt-2" />
                        </div>

                        <div>
                            <InputLabel htmlFor="birth_date" value="Data de Nascimento" />
                            <TextInput
                                id="birth_date"
                                type="date"
                                name="birth_date"
                                value={data.birth_date ? data.birth_date.slice(0, 10) : ''}
                                className="mt-1 block w-full"
                                onChange={(e) => setData('birth_date', e.target.value)}
                                required
                            />
                            <InputError message={errors.birth_date} className="mt-2" />
                        </div>

                        <div>
                            <InputLabel htmlFor="phone" value="Telefone" />
                            <TextInput
                                id="phone"
                                name="phone"
                                value={data.phone}
                                className="mt-1 block w-full"
                                autoComplete="tel"
                                placeholder="(11) 99999-9999"
                                onChange={(e) => setData('phone', e.target.value)}
                                required
                            />
                            <InputError message={errors.phone} className="mt-2" />
                        </div>
                    </div>

                    <div className="space-y-4">
                        <h3 className="text-lg font-semibold text-gray-900 mb-4">Contato</h3>
                        
                        <div>
                            <InputLabel htmlFor="email" value="Email" />
                            <TextInput
                                id="email"
                                type="email"
                                name="email"
                                value={data.email}
                                className="mt-1 block w-full"
                                autoComplete="email"
                                onChange={(e) => setData('email', e.target.value)}
                                required
                            />
                            <InputError message={errors.email} className="mt-2" />
                        </div>

                        <div>
                            <InputLabel htmlFor="address" value="Endereço" />
                            <textarea
                                id="address"
                                name="address"
                                value={data.address}
                                className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="Rua, número, bairro, cidade, CEP"
                                rows="3"
                                onChange={(e) => setData('address', e.target.value)}
                            />
                            <InputError message={errors.address} className="mt-2" />
                        </div>

                        {/* Campo is_active para admin */}
                        {showIsActiveField && (
                            <div>
                                <InputLabel htmlFor="is_active" value="Status" />
                                <select
                                    id="is_active"
                                    name="is_active"
                                    value={data.is_active ? '1' : '0'}
                                    className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    onChange={(e) => setData('is_active', e.target.value === '1')}
                                    required
                                >
                                    <option value="1">Ativo</option>
                                    <option value="0">Inativo</option>
                                </select>
                                <InputError message={errors.is_active} className="mt-2" />
                            </div>
                        )}
                    </div>
                </div>
            );
        }

        // Layout single
        return (
            <div className="space-y-6">
                <div>
                    <InputLabel htmlFor="name" value="Nome Completo" />
                    <TextInput
                        id="name"
                        name="name"
                        value={data.name}
                        className="mt-1 block w-full"
                        autoComplete="name"
                        isFocused={true}
                        onChange={(e) => setData('name', e.target.value)}
                        required
                    />
                    <InputError message={errors.name} className="mt-2" />
                </div>

                <div>
                    <InputLabel htmlFor="email" value="Email" />
                    <TextInput
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        className="mt-1 block w-full"
                        autoComplete="email"
                        onChange={(e) => setData('email', e.target.value)}
                        required
                    />
                    <InputError message={errors.email} className="mt-2" />
                </div>

                <div>
                    <InputLabel htmlFor="phone" value="Telefone" />
                    <TextInput
                        id="phone"
                        name="phone"
                        value={data.phone}
                        className="mt-1 block w-full"
                        autoComplete="tel"
                        placeholder="(11) 99999-9999"
                        onChange={(e) => setData('phone', e.target.value)}
                        required
                    />
                    <InputError message={errors.phone} className="mt-2" />
                </div>

                <div>
                    <InputLabel htmlFor="birth_date" value="Data de Nascimento" />
                    <TextInput
                        id="birth_date"
                        type="date"
                        name="birth_date"
                        value={data.birth_date}
                        className="mt-1 block w-full"
                        onChange={(e) => setData('birth_date', e.target.value)}
                        required
                    />
                    <InputError message={errors.birth_date} className="mt-2" />
                </div>

                <div>
                    <InputLabel htmlFor="address" value="Endereço" />
                    <textarea
                        id="address"
                        name="address"
                        value={data.address}
                        className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        placeholder="Rua, número, bairro, cidade, CEP"
                        rows="3"
                        onChange={(e) => setData('address', e.target.value)}
                    />
                    <InputError message={errors.address} className="mt-2" />
                </div>

                {/* Campo is_active para admin */}
                {showIsActiveField && (
                    <div>
                        <InputLabel htmlFor="is_active" value="Status" />
                        <select
                            id="is_active"
                            name="is_active"
                            value={data.is_active ? '1' : '0'}
                            className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            onChange={(e) => setData('is_active', e.target.value === '1')}
                            required
                        >
                            <option value="1">Ativo</option>
                            <option value="0">Inativo</option>
                        </select>
                        <InputError message={errors.is_active} className="mt-2" />
                    </div>
                )}
            </div>
        );
    };

    const renderPasswordFields = () => {
        const passwordSection = (
            <>
                <div>
                    <InputLabel htmlFor="password" value={passwordRequired ? "Senha" : "Nova Senha"} />
                    <TextInput
                        id="password"
                        type="password"
                        name="password"
                        value={data.password}
                        className="mt-1 block w-full"
                        autoComplete="new-password"
                        onChange={(e) => setData('password', e.target.value)}
                        required={passwordRequired}
                    />
                    <InputError message={errors.password} className="mt-2" />
                    {passwordOptionalText && (
                        <p className="mt-1 text-sm text-gray-600">
                            {passwordOptionalText}
                        </p>
                    )}
                </div>

                <div>
                    <InputLabel htmlFor="password_confirmation" value={passwordRequired ? "Confirmar Senha" : "Confirmar Nova Senha"} />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        value={data.password_confirmation}
                        className="mt-1 block w-full"
                        autoComplete="new-password"
                        onChange={(e) => setData('password_confirmation', e.target.value)}
                        required={passwordRequired}
                    />
                    <InputError message={errors.password_confirmation} className="mt-2" />
                </div>
            </>
        );

        // Se não é obrigatório, colocar em uma seção separada
        if (!passwordRequired) {
            return (
                <div className="pt-6 border-t border-gray-200">
                    <h3 className="text-lg font-semibold text-gray-900 mb-4">
                        {passwordOptionalText ? "Alterar Senha (Opcional)" : "Alterar Senha"}
                    </h3>
                    {formLayout === 'grid' ? (
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {passwordSection}
                        </div>
                    ) : (
                        <div className="space-y-4">
                            {passwordSection}
                        </div>
                    )}
                </div>
            );
        }

        return passwordSection;
    };

    return (
        <form onSubmit={handleSubmit} className="space-y-6">
            {renderFormFields()}
            {renderPasswordFields()}
            
            {/* reCAPTCHA */}
            {showRecaptcha && siteKeyRecaptcha && (
                <div>
                    <div className="flex justify-center">
                        <div 
                            className="g-recaptcha" 
                            data-sitekey={siteKeyRecaptcha}
                            data-callback="handleRecaptcha"
                            ref={recaptchaRef}
                        ></div>
                    </div>
                    <InputError message={errors['g-recaptcha-response']} className="mt-2 text-center" />
                </div>
            )}

            {/* Campos adicionais personalizados */}
            {children}

            <div className="flex items-center justify-end gap-4">
                <PrimaryButton disabled={processing}>
                    {submitButtonText}
                </PrimaryButton>
            </div>
        </form>
    );
}

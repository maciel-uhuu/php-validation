import { Head, Link } from '@inertiajs/react';

export default function Welcome({ auth }) {
    const handleImageError = () => {
        document
            .getElementById('screenshot-container')
            ?.classList.add('!hidden');
        document.getElementById('docs-card')?.classList.add('!row-span-1');
        document
            .getElementById('docs-card-content')
            ?.classList.add('!flex-row');
        document.getElementById('background')?.classList.add('!hidden');
    };

    return (
        <>
            <Head title="Welcome" />
            <div className="bg-gray-50">
                <div className="relative flex min-h-screen flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
                    <div className="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                        
                        <main className="flex items-center justify-center min-h-[calc(100vh-120px)] px-4 sm:px-6 lg:px-8">
                            <div className="max-w-md w-full">
                                {/* Welcome Card */}
                                <div className="bg-white rounded-2xl shadow-xl p-8 ">
                                    <div className="text-center">
                                       
                                        <h2 className="text-3xl font-bold text-gray-900  mb-4">
                                            Bem-vindo!
                                        </h2>
                                       
                                        {/* Registration Button */}
                                        <Link
                                            href={route('client.register')}
                                            className="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl inline-block"
                                        >
                                            Faça seu cadastro aqui
                                        </Link>

                                        {/* Additional Info */}
                                        <div className="mt-6 pt-6 border-t border-gray-200 ">
                                            <p className="text-sm text-gray-500 ">
                                                Já possui uma conta?{' '}
                                                <Link
                                                    href={route('login')}
                                                    className="text-blue-600 hover:text-blue-700 font-medium "
                                                >
                                                    Faça login
                                                </Link>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </main>

                    </div>
                </div>


            </div>
        </>
    );
}

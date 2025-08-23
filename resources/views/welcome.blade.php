<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Tailwind CSS via CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            body {
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            }
        </style>
    </head>
    <body class="bg-gray-50 min-h-screen flex flex-col">
        <!-- Header apenas com botões de login/register -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="text-xl font-bold text-gray-800">
                        {{ config('app.name', 'Laravel') }}
                    </div>
                    
                    @if (Route::has('login'))
                       
                    @endif
                </div>
            </div>
        </header>

        <!-- Conteúdo principal -->
        <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8 text-center">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">
                        Bem-vindo ao Sistema
                    </h1>
                    <p class="text-gray-600">
                        Faça login ou registre-se para acessar o sistema.
                    </p>
                </div>
                
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md transition font-medium">
                        Fazer Login
                    </a>
                    
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-md transition font-medium">
                            Criar Conta
                        </a>
                    @endif
                </div>
            </div>
        </main>

        <!-- Footer opcional -->
        <footer class="bg-white border-t mt-auto">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-gray-500 text-sm">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Todos os direitos reservados.
                </p>
            </div>
        </footer>
    </body>
</html>
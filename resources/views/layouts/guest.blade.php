<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <wireui:scripts />

</head>

<body class="font-sans text-gray-900 antialiased h-full bg-gray-50">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Left Side: Image & Branding (Hidden on mobile) -->
        <div class="hidden lg:flex lg:w-3/5 relative overflow-hidden bg-gray-900">
            <!-- Background Image -->
            <img src="{{ asset('img/background.jpg') }}" alt="{{ config('app.name') }} Background"
                class="absolute inset-0 w-full h-full object-cover opacity-60">
            
            <!-- Modern Gradient Overlay -->
            <div class="absolute inset-0 bg-linear-to-tr from-gray-900 via-gray-900/40 to-transparent"></div>

            <!-- Content Overlay -->
            <div class="relative z-10 flex flex-col justify-center px-12 xl:px-24 h-full w-full text-white">
                <div class="flex flex-col gap-10 max-w-2xl">
                    <a href="/" class="inline-block transition-transform hover:scale-105 focus:outline-hidden">
                        <x-application-logo class="w-20 h-20 fill-current text-white drop-shadow-xl" />
                    </a>
                    
                    <div class="space-y-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-blue-200">
                                {{ __('Plataforma de Ventas') }}
                            </span>
                        </div>

                        <h1 class="text-5xl xl:text-7xl font-black tracking-tight leading-tight">
                            <span class="block text-gray-400 text-2xl xl:text-3xl font-light mb-2 uppercase tracking-[0.2em]">{{ __('Bienvenido a') }}</span>
                            <span class="block text-transparent bg-clip-text bg-linear-to-r from-white to-gray-400">
                                {{ config('app.name') }}
                            </span>
                        </h1>
                        
                        <div class="h-1.5 w-24 bg-blue-600 rounded-full shadow-lg shadow-blue-500/50"></div>
                        
                        <p class="text-xl text-gray-300 max-w-lg leading-relaxed font-light">
                            {{ __('La solución inteligente para potenciar tu negocio, gestionar ventas y optimizar resultados en tiempo real.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="absolute bottom-10 left-12 xl:left-24 z-10 flex items-center gap-6 text-gray-500 text-sm">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
                <span class="h-4 w-px bg-gray-800"></span>
                <a href="#" class="hover:text-gray-300 transition-colors">{{ __('Privacidad') }}</a>
                <a href="#" class="hover:text-gray-300 transition-colors">{{ __('Términos') }}</a>
            </div>
        </div>

        <!-- Right Side: Auth Forms -->
        <div class="flex-1 flex flex-col justify-center py-12 px-6 sm:px-12 lg:px-20 xl:px-32 bg-white relative">
            <!-- Mobile Logo & Header -->
            <div class="lg:hidden flex flex-col items-center mb-10">
                <a href="/" class="mb-4">
                    <x-application-logo class="w-16 h-16 fill-current text-blue-600" />
                </a>
                <h2 class="text-2xl font-bold text-gray-900">{{ config('app.name') }}</h2>
                <p class="text-gray-500 text-sm">{{ __('Inicia sesión para continuar') }}</p>
            </div>

            <div class="mx-auto w-full max-w-md">
                <!-- Content slot with fade-in animation -->
                <div class="animate-fade-in">
                    {{ $slot }}
                </div>
            </div>

            <!-- Mobile Footer -->
            <div class="lg:hidden mt-auto pt-10 text-center text-gray-400 text-xs">
                &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('Todos los derechos reservados.') }}
            </div>
        </div>
    </div>
</body>

</html>

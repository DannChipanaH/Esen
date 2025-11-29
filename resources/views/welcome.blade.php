<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ESEN</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|poppins:600,700" rel="stylesheet" />
        
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            .hero-gradient {
                background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 25%, #3b82f6 50%, #60a5fa 75%, #93c5fd 100%);
            }
            .title-font {
                font-family: 'Poppins', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased bg-gray-50 dark:bg-gray-900">
        <!-- Header Navigation -->
        @if (Route::has('login'))
            <header class="fixed top-0 left-0 right-0 z-50 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border-b border-gray-200 dark:border-gray-700">
                <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <!-- Logo -->
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('images/esen-logo.png') }}" alt="ESEN Logo" class="h-10 w-10 object-contain">
                            <span class="text-xl font-bold title-font bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                                ESEN
                            </span>
                        </div>
                        
                        <!-- Navigation Links -->
                        <div class="flex items-center gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition-colors">
                                    Iniciar Sesión
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                                        Registrarse
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </nav>
            </header>
        @endif

        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
            <!-- Background Gradient -->
            <div class="absolute inset-0 hero-gradient opacity-95"></div>
            


            <!-- Hero Content -->
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
                <div class="text-center">
                    <!-- Icon -->
                    <div class="flex justify-center mb-8">
                        <div class="inline-flex items-center justify-center w-32 h-32 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 shadow-2xl p-4">
                            <img src="{{ asset('images/esen-logo.png') }}" alt="ESEN Logo" class="w-full h-full object-contain">
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold text-white mb-6 title-font">
                        Sistema de Gestión
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="text-2xl sm:text-3xl text-blue-50 max-w-3xl mx-auto mb-10 leading-relaxed title-font">
                        Escuela de Enfermería ESEN
                    </p>
                    
                    <p class="text-lg sm:text-xl text-blue-100 max-w-2xl mx-auto mb-12">
                        Plataforma integral para la gestión administrativa del área de enfermería
                    </p>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-8 py-4 bg-white text-blue-600 hover:bg-blue-50 font-semibold rounded-lg transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                                Ir al Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-8 py-4 bg-white text-blue-600 hover:bg-blue-50 font-semibold rounded-lg transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Iniciar Sesión
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-blue-800/50 backdrop-blur-sm text-white hover:bg-blue-800/70 font-semibold rounded-lg transition-all duration-200 border border-white/20">
                                    Crear Cuenta
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </section>


    </body>
</html>

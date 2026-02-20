<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Zampa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-50">

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        {{-- LADO IZQUIERDO: Imagen (Solo visible en PC) --}}
        <div class="hidden lg:block lg:w-1/2 bg-cover bg-center relative" 
             style="background-image: url('{{ asset('img/fondo-menu.png') }}');">
             <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                 <div class="text-white text-center p-10">
                     <h2 class="text-4xl font-bold mb-4 font-serif">Bienvenido de nuevo</h2>
                     <p class="text-xl">¿Listo para pedir tu hamburguesa favorita?</p>
                 </div>
             </div>
        </div>

        {{-- LADO DERECHO: Formulario (Blanco) --}}
        {{-- Agregamos 'relative' para posicionar el botón volver --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 relative min-h-screen">
            
            {{-- BOTÓN VOLVER (NUEVO) --}}
            <a href="{{ route('menu') }}" class="absolute top-6 left-6 flex items-center gap-2 text-gray-500 hover:text-teal-600 transition font-bold text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                VOLVER
            </a>

            <div class="w-full max-w-md mt-10 lg:mt-0"> {{-- Margen superior en móvil para no chocar con el botón volver --}}
                
                <div class="flex justify-center mb-8">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="Zampa Logo" class="w-32">
                    </a>
                </div>

                <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">Iniciar Sesión</h2>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700">Correo Electrónico</label>
                        <input id="email" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 p-2 border" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <label for="password" class="block font-medium text-sm text-gray-700">Contraseña</label>
                        <input id="password" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 p-2 border" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
                            <span class="ml-2 text-sm text-gray-600">Recordarme</span>
                        </label>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-end mt-6 gap-4">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-600 hover:text-teal-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500" href="{{ route('password.request') }}">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif

                        <button class="w-full sm:w-auto bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-6 rounded-full transition shadow-lg">
                            Iniciar Sesión
                        </button>
                    </div>
                    
                    <div class="mt-8 text-center border-t pt-6">
                        <p class="text-sm text-gray-600">¿No tienes cuenta? <a href="{{ route('register') }}" class="text-teal-600 font-bold hover:underline">Regístrate aquí</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
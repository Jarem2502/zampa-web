<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Zampa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-50">

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        {{-- LADO IZQUIERDO: Imagen (Visible en PC) --}}
        <div class="hidden lg:block lg:w-1/2 bg-cover bg-center relative" 
             style="background-image: url('{{ asset('img/fondo-home.png') }}');">
             <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                 <div class="text-white text-center p-10">
                     <h2 class="text-4xl font-bold mb-4 font-serif">Únete a la familia Zampa</h2>
                     <p class="text-xl">Promociones exclusivas y el mejor sabor.</p>
                 </div>
             </div>
        </div>

        {{-- LADO DERECHO: Formulario --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 relative min-h-screen">
            
            {{-- BOTÓN VOLVER --}}
            <a href="{{ route('menu') }}" class="absolute top-6 left-6 flex items-center gap-2 text-gray-500 hover:text-teal-600 transition font-bold text-sm z-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                VOLVER
            </a>

            <div class="w-full max-w-md mt-12 lg:mt-0"> {{-- Margen para el móvil --}}
                
                <div class="flex justify-center mb-6">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="Zampa Logo" class="w-28">
                    </a>
                </div>

                <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Crear Cuenta</h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700">Nombre Completo</label>
                        <input id="name" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 p-2 border" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <label for="email" class="block font-medium text-sm text-gray-700">Correo Electrónico</label>
                        <input id="email" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 p-2 border" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <label for="password" class="block font-medium text-sm text-gray-700">Contraseña</label>
                        <input id="password" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 p-2 border" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirmar Contraseña</label>
                        <input id="password_confirmation" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 p-2 border" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    {{-- BOTONES: Ajustados para móvil (columna) y PC (fila) --}}
                    <div class="flex flex-col sm:flex-row items-center justify-end mt-8 gap-4">
                        <a class="underline text-sm text-gray-600 hover:text-teal-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 order-2 sm:order-1" href="{{ route('login') }}">
                            ¿Ya tienes cuenta?
                        </a>

                        <button class="w-full sm:w-auto bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-full transition shadow-lg order-1 sm:order-2">
                            REGISTRARSE
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Zampa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased">

    <div class="min-h-screen flex">
        
        <div class="hidden lg:block w-1/2 bg-cover bg-center" 
             style="background-image: url('{{ asset('img/fondo-home.png') }}');">
             <div class="h-full w-full bg-black bg-opacity-60 flex items-center justify-center">
                 <div class="text-white text-center p-10">
                     <h2 class="text-4xl font-bold mb-4 font-serif">¿Problemas para entrar?</h2>
                     <p class="text-xl">No te preocupes, te ayudaremos a recuperar el acceso en un momento.</p>
                 </div>
             </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8">
            <div class="w-full max-w-md">
                
                <div class="flex justify-center mb-8">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="Zampa Logo" class="w-32">
                    </a>
                </div>

                <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Recuperar Contraseña</h2>
                
                <p class="text-sm text-gray-600 mb-6 text-center">
                    Dinos tu correo electrónico y te enviaremos un enlace para que elijas una nueva contraseña.
                </p>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div>
                        <label for="email" class="block font-medium text-sm text-gray-700">Correo Electrónico</label>
                        <input id="email" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 p-2 border" type="email" name="email" :value="old('email')" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="flex flex-col gap-4 mt-6">
                        <button class="w-full bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-6 rounded-full transition text-center">
                            ENVIAR ENLACE
                        </button>
                        
                        <a href="{{ route('login') }}" class="text-center text-sm text-gray-600 hover:text-green-600 font-bold underline">
                            Regresar al inicio de sesión
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
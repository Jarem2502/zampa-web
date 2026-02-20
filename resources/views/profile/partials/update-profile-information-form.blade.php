<section>
    <header>
        <h2 class="text-lg font-black text-gray-900 uppercase italic">
            {{ __('Información del Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 italic">
            {{ __("Actualiza la información de tu cuenta, tu correo y tu foto de perfil.") }}
        </p>
    </header>

    {{-- Formulario de verificación (No tocar) --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- IMPORTANTE: Agregamos enctype="multipart/form-data" para poder subir la foto --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- SECCIÓN DE FOTO DE PERFIL --}}
        <div class="flex flex-col items-center mb-8 bg-gray-50 p-6 rounded-3xl border border-dashed border-gray-300">
            <div class="relative group">
                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-xl ring-4 ring-teal-500/20">
                    <img id="preview" 
                         src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D9488&color=fff&size=128' }}" 
                         class="w-full h-full object-cover">
                </div>
                
                <label for="avatar" class="absolute bottom-0 right-0 bg-teal-500 p-2 rounded-full text-white cursor-pointer shadow-lg hover:bg-teal-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    </svg>
                    <input type="file" id="avatar" name="avatar" class="hidden" onchange="previewImage(event)">
                </label>
            </div>
            <p class="text-[10px] text-gray-400 mt-3 font-bold uppercase tracking-widest">Toca el icono para cambiar foto</p>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        {{-- CAMPO: NOMBRE --}}
        <div>
            <x-input-label for="name" :value="__('Nombre Completo')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- CAMPO: EMAIL --}}
        <div>
            <x-input-label for="email" :value="__('Correo Electrónico')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-gray-800">
                        {{ __('Tu dirección de correo no está verificada.') }}
                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md">
                            {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                        </button>
                    </p>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Guardar Cambios') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-bold"
                >{{ __('¡Perfil actualizado!') }}</p>
            @endif
        </div>
    </form>
</section>

{{-- SCRIPT PARA VISTA PREVIA --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@extends('layouts.web')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-6xl">
    
    <div class="flex flex-col lg:flex-row gap-10">
        
        {{-- COLUMNA IZQUIERDA: Formulario de Pago --}}
        <div class="lg:w-2/3">
            
            {{-- Botón Volver y Título --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ $tipo_pedido == 'mesa' ? route('checkout.mesas') : route('checkout.index') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-400 hover:text-[#0D9488] hover:border-[#0D9488] hover:bg-teal-50 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <div>
                    <h1 class="text-3xl font-black uppercase italic tracking-tighter text-gray-800">Finalizar Pago 💸</h1>
                    @if($tipo_pedido == 'mesa')
                        <p class="text-[10px] font-bold text-[#0D9488] uppercase tracking-[0.2em] mt-1 bg-teal-50 inline-block px-3 py-1 rounded-full border border-teal-100">
                            MESA {{ \App\Models\Table::find($mesa_id)->name ?? $mesa_id }} • {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }} • {{ $hora_formateada }}
                        </p>
                    @else
                        <p class="text-[10px] font-bold text-[#0D9488] uppercase tracking-[0.2em] mt-1 bg-teal-50 inline-block px-3 py-1 rounded-full border border-teal-100">
                            RECOJO EN TIENDA
                        </p>
                    @endif
                </div>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-50">
                @csrf
                
                {{-- 1. Selección de Yape o Plin --}}
                <div class="mb-8">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-800 mb-4 flex items-center gap-2"><span class="bg-gray-100 text-gray-400 rounded-full w-5 h-5 flex items-center justify-center">1</span> Elige y Escanea el QR</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer relative">
                            <input type="radio" name="metodo_pago" value="yape" class="peer sr-only" required>
                            <div class="p-6 rounded-2xl border-2 bg-white border-gray-100 peer-checked:border-[#742384] peer-checked:bg-[#742384]/5 hover:border-[#742384]/30 transition-all text-center flex flex-col items-center">
                                <img src="{{ asset('img/yape.jpg') }}" class="h-12 mb-3 object-contain rounded-lg shadow-sm" alt="Yape">
                                <span class="font-black text-[#742384] uppercase text-xs">Yapear</span>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="metodo_pago" value="plin" class="peer sr-only" required>
                            <div class="p-6 rounded-2xl border-2 bg-white border-gray-100 peer-checked:border-[#00E0A6] peer-checked:bg-[#00E0A6]/5 hover:border-[#00E0A6]/30 transition-all text-center flex flex-col items-center">
                                <img src="{{ asset('img/plin.jpg') }}" class="h-12 mb-3 object-contain rounded-lg shadow-sm" alt="Plin">
                                <span class="font-black text-[#00E0A6] uppercase text-xs">Plinear</span>
                            </div>
                        </label>
                    </div>

                    {{-- QR MÁGICO --}}
                    <div id="qr-section" class="hidden mt-6 bg-gray-50 p-6 rounded-2xl border border-gray-100 text-center transition-all">
                        <p id="qr-instructions" class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-4">Escanea para pagar</p>
                        <div class="bg-white p-2 inline-block rounded-2xl shadow-sm border border-gray-200">
                            <img id="qr-img" src="" class="w-40 h-40 object-contain rounded-xl">
                        </div>
                        <p id="qr-number" class="text-2xl font-black mt-4 tracking-wider">999 999 999</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Titular: Zampa Café & Burger</p>
                    </div>
                </div>

                {{-- 2. Subida de Comprobante con Vista Previa MEJORADA --}}
                <div class="mb-8">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-800 mb-4 flex items-center gap-2"><span class="bg-gray-100 text-gray-400 rounded-full w-5 h-5 flex items-center justify-center">2</span> Sube tu comprobante</h3>
                    
                    <label class="relative flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all overflow-hidden group">
                        
                        <div id="upload-placeholder" class="flex flex-col items-center justify-center pt-5 pb-6 transition-opacity">
                            <svg class="w-10 h-10 mb-3 text-gray-400 group-hover:text-[#0D9488] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest">Haz clic o arrastra tu captura aquí</p>
                        </div>

                        {{-- AQUÍ ESTÁ LA MAGIA: Cambiamos object-cover por object-contain y agregamos padding --}}
                        <img id="image-preview" class="absolute inset-0 w-full h-full object-contain p-2 bg-gray-100 hidden" />
                        
                        <div id="change-photo-badge" class="absolute bottom-3 right-3 bg-black/70 text-white text-[9px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg hidden backdrop-blur-sm shadow-md">Cambiar Foto</div>

                        <input type="file" id="comprobante" name="comprobante" accept="image/*" class="hidden" required />
                    </label>
                    @error('comprobante') <span class="text-red-500 text-[10px] font-bold mt-2 block uppercase tracking-widest">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-[#0D9488] text-white py-5 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-teal-100 hover:bg-[#0b7a70] transition-all active:scale-[0.98] flex justify-center items-center gap-2">
                    Completar Pedido 🚀
                </button>
            </form>
        </div>

        {{-- COLUMNA DERECHA: Resumen del Pedido (Cart) --}}
        <div class="lg:w-1/3">
            <div class="bg-gray-50 p-8 rounded-[2rem] border border-gray-100 sticky top-24">
                <h3 class="text-lg font-black uppercase italic tracking-tighter text-gray-800 mb-6 border-b border-gray-200 pb-4">Resumen de tu Pedido</h3>
                
                <div class="space-y-4 mb-6 max-h-[40vh] overflow-y-auto cart-scroll pr-2">
                    @if(session('cart'))
                        @foreach(session('cart') as $details)
                            <div class="flex items-center gap-4 bg-white p-3 rounded-xl shadow-sm border border-gray-50">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    @if(isset($details['image']) && $details['image'] != '')
                                        <img src="{{ asset('storage/' . $details['image']) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xl">🍔</div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800 text-[10px] uppercase leading-tight">{{ $details['name'] }}</h4>
                                    <p class="text-gray-400 text-[10px] font-bold mt-0.5">Cant: {{ $details['quantity'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-black text-[#0D9488] text-sm">S/ {{ number_format($details['price'] * $details['quantity'], 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-center text-gray-400 text-xs font-bold py-4">Tu pedido está vacío.</p>
                    @endif
                </div>

                @php $total = 0; if(session('cart')) foreach(session('cart') as $details) $total += $details['price'] * $details['quantity']; @endphp
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 font-black uppercase text-[10px] tracking-widest">Total a Pagar</span>
                        <span class="text-3xl font-black text-gray-900 leading-none">S/ {{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- SCRIPT PARA MAGIA DEL QR Y VISTA PREVIA --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. MAGIA DEL QR
        const radios = document.querySelectorAll('input[name="metodo_pago"]');
        const qrSection = document.getElementById('qr-section');
        const qrImg = document.getElementById('qr-img');
        const qrNumber = document.getElementById('qr-number');
        const qrInstructions = document.getElementById('qr-instructions');

        radios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                qrSection.classList.remove('hidden'); 
                
                if (e.target.value === 'yape') {
                    qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=YAPE_ZAMPA_999999999&color=742384';
                    qrNumber.innerText = '999 999 999';
                    qrNumber.className = 'text-2xl font-black mt-4 tracking-wider text-[#742384]';
                    qrInstructions.innerText = 'Escanea con Yape para pagar';
                } else if (e.target.value === 'plin') {
                    qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=PLIN_ZAMPA_999999999&color=00E0A6';
                    qrNumber.innerText = '999 999 999';
                    qrNumber.className = 'text-2xl font-black mt-4 tracking-wider text-[#00E0A6]';
                    qrInstructions.innerText = 'Escanea con Plin para pagar';
                }
            });
        });

        // 2. MAGIA DE LA VISTA PREVIA DE LA IMAGEN
        const fileInput = document.getElementById('comprobante');
        const imagePreview = document.getElementById('image-preview');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const changePhotoBadge = document.getElementById('change-photo-badge');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    imagePreview.src = event.target.result;
                    imagePreview.classList.remove('hidden');
                    changePhotoBadge.classList.remove('hidden');
                    uploadPlaceholder.classList.add('opacity-0'); 
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
@extends('layouts.web')

@section('content')
<div class="bg-white">

    {{-- 1. PORTADA LIMPIA --}}
    <div class="relative h-[40vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover brightness-50">
        </div>
        <div class="relative z-10 text-center">
            <h1 class="text-5xl md:text-6xl font-black text-white uppercase italic tracking-tighter">
                Nosotros
            </h1>
            <div class="w-16 h-1 bg-[#0D9488] mx-auto mt-4 rounded-full"></div>
        </div>
    </div>

    {{-- 2. HISTORIA (DISEÑO TIPO PROCAFÉS) --}}
    {{-- Usamos max-w-6xl para que no esté pegado a los bordes --}}
    <div class="container mx-auto px-6 py-20 md:py-28 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            {{-- IZQUIERDA: TEXTO EXACTO DE ZAMPA --}}
            <div class="space-y-6">
                {{-- Decoración hojita simple arriba (como referencia) --}}
                <div class="text-[#0D9488] mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>

                <h2 class="text-3xl md:text-4xl font-black text-gray-800 leading-tight">
                    Trabajamos en nuestra sazón de nuestros platos para darte la calidad que te mereces
                </h2>

                <div class="text-gray-600 text-sm md:text-[15px] leading-relaxed space-y-4 text-justify font-medium">
                    <p>
                        «Zampa» nació del sueño de sus fundadores de crear un espacio donde la buena comida se combine con momentos felices. Inspirados por sus experiencias laborales y su pasión por la gastronomía, decidieron emprender un camino propio, dando vida a una marca juvenil, fresca y familiar.
                    </p>
                    <p>
                        El nombre «Zampa» surge de una expresión popular que evoca comer rápido, con ganas y sin vueltas, tal como lo hacen los peruanos cuando disfrutan de un buen plato. Representa esa conexión entre la *comida rápida* y la *pasión peruana por el sabor*, en un concepto fresco, juvenil y cercano.
                    </p>
                    <p>
                        Desde sus inicios, Zampa se ha propuesto romper con lo tradicional dentro de la comida rápida, ofreciendo productos elaborados con ingredientes de calidad, sabores innovadores y un toque de cariño en cada preparación.
                    </p>
                    <p>
                        Con un estilo moderno y un espíritu cálido, la marca se ha convertido en sinónimo de *buen sabor, servicio amable y momentos auténticos*. Hoy, Zampa continúa creciendo con la misma visión que la vio nacer: brindar experiencias gastronómicas únicas que unen a las personas alrededor de la mesa.
                    </p>
                </div>
            </div>

            {{-- DERECHA: COLLAGE DE FOTOS (LIMPIO) --}}
            <div class="grid grid-cols-2 gap-4 h-full pl-0 lg:pl-10">
                <div class="row-span-2 overflow-hidden rounded-[2.5rem] shadow-xl h-full">
                    <img src="https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover hover:scale-105 transition duration-700">
                </div>
                <div class="overflow-hidden rounded-[2.5rem] shadow-xl aspect-square">
                    <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover hover:scale-105 transition duration-700">
                </div>
                <div class="overflow-hidden rounded-[2.5rem] shadow-xl aspect-square">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover hover:scale-105 transition duration-700">
                </div>
            </div>
        </div>
    </div>

    {{-- 3. FILOSOFÍA ORGANIZACIONAL (TEXTO EXACTO) --}}
    <div class="bg-[#1a1a1a] text-white py-24">
        <div class="container mx-auto px-6 max-w-7xl">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black uppercase tracking-wider">Filosofía Organizacional.</h2>
                <div class="w-32 h-1 bg-white mx-auto mt-6 opacity-20 decoration-wavy"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center px-4">
                
                {{-- VISIÓN --}}
                <div class="space-y-6">
                    <h3 class="text-2xl font-black uppercase tracking-widest text-[#0D9488]">VISIÓN</h3>
                    <p class="text-gray-300 text-sm leading-loose">
                        Dentro de 5 años, convertirnos en una empresa referente en el sector gastronómico de Huancayo, destacando por nuestra propuesta innovadora, la excelencia en el servicio y el desarrollo integral de un equipo joven, comprometido y con vocación de crecimiento.
                    </p>
                </div>

                {{-- MISIÓN --}}
                <div class="space-y-6 relative">
                    {{-- Líneas separadoras en PC --}}
                    <div class="hidden md:block absolute left-0 top-10 bottom-10 w-px bg-white/10"></div>
                    <div class="hidden md:block absolute right-0 top-10 bottom-10 w-px bg-white/10"></div>
                    
                    <h3 class="text-2xl font-black uppercase tracking-widest text-[#0D9488]">MISIÓN</h3>
                    <p class="text-gray-300 text-sm leading-loose px-4">
                        Brindar experiencias culinarias de alta calidad a través de una propuesta innovadora, accesible y enfocada en el detalle, en un entorno dinámico donde el talento joven encuentra oportunidades reales de aprendizaje, evolución e integración.
                    </p>
                </div>

                {{-- PROPÓSITO --}}
                <div class="space-y-6">
                    <h3 class="text-2xl font-black uppercase tracking-widest text-[#0D9488]">PROPÓSITO</h3>
                    <p class="text-gray-300 text-sm leading-loose">
                        Impulsar una cultura organizacional centrada en las personas, donde cada colaborador y cliente se sienta valorado, motivado y parte de una historia de crecimiento compartido.
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
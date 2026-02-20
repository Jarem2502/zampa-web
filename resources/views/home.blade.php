@extends('layouts.web')

@section('content')
<div class="relative h-screen bg-cover bg-center" style="background-image: url('{{ asset('img/fondo-home.png') }}');">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-center items-center text-center text-white">
        <h1 class="text-6xl font-bold mb-4 font-serif">Zampa</h1>
        <p class="text-2xl text-teal-400 mb-2">Zampa: El verdadero sabor que te llena</p>
        <p class="text-xl">Zampa Café & Burger</p>
    </div>
</div>
@endsection
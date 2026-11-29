@extends('layouts.app')

@section('title', 'No Encontrado')

@section('contents')
    <div class="flex flex-col items-center justify-center min-h-[60vh]">
        <h1 class="text-6xl font-bold">404</h1>
        <p class="mt-4 text-xl text-gray-600">
            La página no existe
        </p>
        <a href="{{ route('dashboard') }}" 
           class="mt-6 inline-block px-6 py-3 bg-purple-950 text-white rounded-lg">
            Regresar
        </a>
    </div>
@endsection
@extends('layouts.auth')

@section('title')
Confirma tu cuenta
@endsection

@section('auth-contents')
    <div class="container">
        <p class="mt-5 text-lg">
            Tu cuenta ha sido creada exitosamente. Antes de continuar, por favor revisa tu correo electrónico para un enlace de verificación.
        </p>

        @if (session('success'))
            <x-alert :message="session('success')" />
        @endif

        {{-- Form para reenviar el email si no recibiste el enlace de verificación o venció --}}
        <form method="POST" action="{{ route('verification.send') }}" >
            @csrf
            <input 
                type="submit" 
                class="bg-amber-500 w-full text-center rounded mt-5 px-5 py-2 uppercase font-bold cursor-pointer"
                value="Reenviar correo de verificación"
            />
        </form>
    </div>
@endsection
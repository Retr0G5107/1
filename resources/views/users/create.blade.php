@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Nuevo Usuario</h1>
        <p class="mt-2 text-gray-500">Completa la información para registrar un nuevo miembro.</p>
    </div>

    <div class="bg-white rounded-3xl premium-shadow p-8 border border-gray-100">
        <form action="/usuarios" method="POST" class="space-y-6">
            @csrf
            <!-- IMPORTANTE//// Token de seguridad obligatorio -->

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre Completo</label>
                <input type="text" name="name" id="name" required class="block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-black focus:ring-black sm:text-sm py-3 px-4 transition-all duration-200" placeholder="Ej: Bruno Díaz">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Correo Electrónico</label>
                <input type="email" name="email" id="email" required class="block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-black focus:ring-black sm:text-sm py-3 px-4 transition-all duration-200" placeholder="ejemplo@correo.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                <input type="password" name="password" id="password" required class="block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-black focus:ring-black sm:text-sm py-3 px-4 transition-all duration-200" placeholder="••••••••">
            </div>

            <div class="pt-4 flex items-center justify-end gap-4">
                <a href="/usuarios" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Cancelar</a>
                <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-full text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all duration-200">
                    Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

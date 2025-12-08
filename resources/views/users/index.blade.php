@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 tracking-tight">Usuarios</h1>
        <p class="mt-2 text-gray-500 text-lg font-light">Gestiona los miembros de tu organización.</p>
    </div>
    <a href="/usuarios/crear" class="group relative inline-flex items-center justify-center px-6 py-3 text-sm font-medium text-white transition-all duration-200 bg-black rounded-full hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
        <span>Crear Nuevo Usuario</span>
        <svg class="w-4 h-4 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
        </svg>
    </a>
</div>

<div class="bg-white rounded-3xl premium-shadow overflow-hidden border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-50/50">
                <tr class="text-left text-xs font-semibold tracking-wide text-gray-500 uppercase border-b border-gray-100">
                    <th class="px-8 py-6">Usuario</th>
                    <th class="px-8 py-6">Estado</th>
                    <th class="px-8 py-6">Rol</th>
                    <th class="px-8 py-6 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50/80 transition-colors duration-200">
                    <td class="px-8 py-5">
                        <div class="flex items-center">
                            <div class="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center text-lg font-bold text-gray-600 border border-gray-200">
                                {{ substr($user['name'], 0, 1) }}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-bold text-gray-900">{{ $user['name'] }}</div>
                                <div class="text-sm text-gray-500 font-light">{{ $user['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span>
                            Activo
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-sm text-gray-500">Miembro</span>
                    </td>
                    <td class="px-8 py-5 text-right flex justify-end items-center gap-4">
                        <!-- Botón Editar (Link) -->
                        <a href="/usuarios/{{ $user->id }}/editar" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">Editar</a>

                        <!-- Botón Borrar -->
                        <form action="/usuarios/{{ $user->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-sm" onclick="return confirm('¿Seguro?')">
                                Borrar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer de la tabla -->
    <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/30 flex items-center justify-between">
        <span class="text-sm text-gray-500">Mostrando {{ count($users) }} resultados</span>
        <div class="flex gap-2">
            <button class="px-3 py-1 text-sm text-gray-400 hover:text-gray-900 disabled:opacity-50" disabled>Anterior</button>
            <button class="px-3 py-1 text-sm text-gray-400 hover:text-gray-900 disabled:opacity-50" disabled>Siguiente</button>
        </div>
    </div>
</div>
@endsection

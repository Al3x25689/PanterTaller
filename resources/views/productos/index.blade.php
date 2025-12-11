<x-app-layout>
    <x-slot name="header">
        Inventario del Taller
    </x-slot>

    <div class="bg-gray-800 shadow-xl rounded-lg p-6 border border-gray-700">

        {{-- BOTÓN SOLO PARA @panter.com --}}
        @if(str_ends_with(auth()->user()->email, '@panter.com'))
            <a href="{{ route('productos.create') }}"
                class="mb-4 inline-block bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-white font-semibold">
                ➕ Agregar nuevo producto
            </a>
        @endif

        <table class="min-w-full mt-4 bg-gray-900 text-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-700 text-red-400">
                <tr>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Cantidad</th>
                    <th class="px-4 py-3 text-left">Precio</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productos as $producto)
                    <tr class="border-b border-gray-700 hover:bg-gray-800">
                        <td class="px-4 py-3">{{ $producto->nombre }}</td>
                        <td class="px-4 py-3">{{ $producto->cantidad }}</td>
                        <td class="px-4 py-3">$ {{ number_format($producto->precio, 2) }}</td>

                        <td class="px-4 py-3 flex gap-3 justify-center">

                            {{-- SOLO LOS ADMIN DE @panter.com PUEDEN EDITAR/ELIMINAR --}}
                            @if(str_ends_with(auth()->user()->email, '@panter.com'))

                                <a href="{{ route('productos.edit', $producto->id) }}"
                                   class="text-blue-400 hover:text-blue-300 font-semibold">
                                    ✏️ Editar
                                </a>

                                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:text-red-400 font-semibold"
                                            onclick="return confirm('¿Eliminar producto?')">
                                        🗑️ Eliminar
                                    </button>
                                </form>

                            @else
                                <span class="text-gray-400 italic">Sin permisos</span>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-400 py-4">
                            No hay productos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

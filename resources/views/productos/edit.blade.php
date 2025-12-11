<x-app-layout>
    <x-slot name="header">
        Editar Producto
    </x-slot>

    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 shadow-xl max-w-xl mx-auto">

        <form action="{{ route('productos.update', $producto->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-2">Nombre</label>
            <input name="nombre" value="{{ $producto->nombre }}"
                class="w-full p-2 mb-3 bg-gray-900 border border-gray-600 rounded text-white">

            <label class="block mb-2">Descripción</label>
            <textarea name="descripcion"
                class="w-full p-2 mb-3 bg-gray-900 border border-gray-600 rounded text-white">
                {{ $producto->descripcion }}
            </textarea>

            <label class="block mb-2">Cantidad</label>
            <input type="number" name="cantidad" value="{{ $producto->cantidad }}"
                class="w-full p-2 mb-3 bg-gray-900 border border-gray-600 rounded text-white">

            <label class="block mb-2">Precio ($)</label>
            <input type="number" name="precio" step="0.01" value="{{ $producto->precio }}"
                class="w-full p-2 mb-4 bg-gray-900 border border-gray-600 rounded text-white">

            <button class="w-full bg-blue-600 hover:bg-blue-700 py-2 rounded text-white font-semibold">
                Actualizar
            </button>
        </form>
    </div>
</x-app-layout>

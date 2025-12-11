<x-app-layout>
    <x-slot name="header">
        Agregar Producto
    </x-slot>

    <div class="bg-gray-800 p-6 rounded-lg border border-gray-700 shadow-xl max-w-xl mx-auto">

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf

            <label class="block mb-2">Nombre</label>
            <input name="nombre" class="w-full p-2 mb-3 bg-gray-900 border border-gray-600 rounded text-white">

            <label class="block mb-2">Descripción</label>
            <textarea name="descripcion"
                class="w-full p-2 mb-3 bg-gray-900 border border-gray-600 rounded text-white"></textarea>

            <label class="block mb-2">Cantidad</label>
            <input type="number" name="cantidad"
                class="w-full p-2 mb-3 bg-gray-900 border border-gray-600 rounded text-white">

            <label class="block mb-2">Precio ($)</label>
            <input type="number" name="precio" step="0.01"
                class="w-full p-2 mb-4 bg-gray-900 border border-gray-600 rounded text-white">

            <button class="w-full bg-red-600 hover:bg-red-700 py-2 rounded text-white font-semibold">
                Guardar
            </button>
        </form>
    </div>
</x-app-layout>

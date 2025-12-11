<x-app-layout>
    <x-slot name="header">
        Solicitar Producto
    </x-slot>

    <div class="bg-gray-800 shadow-xl rounded-lg p-6 border border-gray-700 max-w-xl mx-auto">

        <h2 class="text-red-400 text-xl font-bold mb-4">Nueva Solicitud</h2>

        <form action="{{ route('solicitudes.store') }}" method="POST">
            @csrf

            <!-- Producto -->
            <label class="block text-gray-300 mb-2">Producto:</label>
            <select name="producto_id" class="w-full bg-gray-900 border border-gray-700 text-gray-200 p-2 rounded">
                @foreach($productos as $producto)
                    <option value="{{ $producto->id }}">
                        {{ $producto->nombre }} (Stock: {{ $producto->cantidad }})
                    </option>
                @endforeach
            </select>

            <!-- Cantidad -->
            <label class="block text-gray-300 mt-4 mb-2">Cantidad:</label>
            <input type="number" name="cantidad"
                   class="w-full bg-gray-900 border border-gray-700 text-gray-200 p-2 rounded"
                   min="1" required>

            <button class="mt-5 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded w-full">
                Enviar Solicitud
            </button>
        </form>

    </div>
</x-app-layout>

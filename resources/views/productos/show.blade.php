<x-app-layout>
  <x-slot name="header">{{ $producto->nombre }}</x-slot>

  <div class="bg-gray-800 p-6 rounded max-w-lg mx-auto">
    <p class="mb-4">Stock: {{ $producto->cantidad }}</p>
    <p class="mb-4">Precio: ${{ number_format($producto->precio, 2) }}</p>

    @unless(str_ends_with(auth()->user()->email, '@panter.com'))
      <form action="{{ route('solicitudes.store') }}" method="POST" class="flex gap-2">
        @csrf
        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
        <input type="number" name="cantidad" min="1" value="1"
               class="text-black p-2 rounded w-28" required>
        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
          🚗 Solicitar
        </button>
      </form>
    @endunless
  </div>
</x-app-layout>

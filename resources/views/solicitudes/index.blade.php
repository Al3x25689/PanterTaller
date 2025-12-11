<x-app-layout>
    <x-slot name="header">
        Solicitudes del Taller
    </x-slot>

    <div class="bg-gray-800 shadow-xl rounded-lg p-6 border border-gray-700">

        <h2 class="text-red-400 text-xl font-bold mb-4">Mis Solicitudes</h2>

        <table class="min-w-full mt-4 bg-gray-900 text-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-700 text-red-400">
                <tr>
                    <th class="px-4 py-3 text-left">Producto</th>
                    <th class="px-4 py-3 text-left">Cantidad</th>
                    <th class="px-4 py-3 text-left">Estado</th>
                    <th class="px-4 py-3 text-left">Fecha</th>

                    @if(str_ends_with(auth()->user()->email, '@panter.com'))
                        <th class="px-4 py-3">Acciones</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($solicitudes as $solicitud)
                    <tr class="border-b border-gray-700 hover:bg-gray-800">
                        <td class="px-4 py-3">{{ $solicitud->producto->nombre }}</td>
                        <td class="px-4 py-3">{{ $solicitud->cantidad }}</td>

                        <td class="px-4 py-3">
                            @if($solicitud->estado == 'pendiente')
                                <span class="text-yellow-400 font-bold">Pendiente</span>
                            @elseif($solicitud->estado == 'aceptada')
                                <span class="text-green-400 font-bold">Aceptada</span>
                            @else
                                <span class="text-red-400 font-bold">Rechazada</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">{{ $solicitud->created_at->format('d/m/Y') }}</td>

                        @if(str_ends_with(auth()->user()->email, '@panter.com'))
                            <td class="px-4 py-3 flex gap-3">

                                @if($solicitud->estado == 'pendiente')
                                    <form method="POST" action="{{ route('solicitudes.aceptar', $solicitud->id) }}">
                                        @csrf
                                        <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded">
                                            ✔ Aceptar
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('solicitudes.rechazar', $solicitud->id) }}">
                                        @csrf
                                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            ✖ Rechazar
                                        </button>
                                    </form>
                                @endif

                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-400 py-4">
                            No hay solicitudes registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

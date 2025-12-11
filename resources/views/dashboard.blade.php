<x-app-layout>
    <x-slot name="header">
        Panel del Taller
    </x-slot>

    <div class="grid gap-6 md:grid-cols-3">

        <!-- Tarjeta: Productos -->
        <a href="{{ route('productos.index') }}" class="block transform hover:scale-[1.01] transition bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 rounded-lg p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm text-gray-300">Inventario</h3>
                    <p class="mt-2 text-2xl font-bold text-red-400">Ver Productos</p>
                </div>
                <div class="text-4xl">📦</div>
            </div>
            <p class="mt-4 text-sm text-gray-400">Ver y gestionar el inventario (solo admins pueden editar/crear).</p>
        </a>

        <!-- Tarjeta: Solicitudes -->
        <a href="{{ route('solicitudes.index') }}" class="block transform hover:scale-[1.01] transition bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 rounded-lg p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm text-gray-300">Solicitudes</h3>
                    <p class="mt-2 text-2xl font-bold text-red-400">Solicitudes</p>
                </div>
                <div class="text-4xl">📝</div>
            </div>
            <p class="mt-4 text-sm text-gray-400">Crear y revisar solicitudes. Admin puede aceptar/rechazar.</p>
        </a>

        <!-- Tarjeta: Crear solicitud rápida -->
        <a href="{{ route('solicitudes.create') }}" class="block transform hover:scale-[1.01] transition bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 rounded-lg p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm text-gray-300">Nueva solicitud</h3>
                    <p class="mt-2 text-2xl font-bold text-red-400">Pedir repuesto</p>
                </div>
                <div class="text-4xl">🚗</div>
            </div>
            <p class="mt-4 text-sm text-gray-400">Abrir formulario rápido para solicitar un producto.</p>
        </a>

    </div>

    <!-- Estadísticas rápidas -->
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow">
            <p class="text-sm text-gray-400">Total productos</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ \App\Models\Producto::count() }}</p>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow">
            <p class="text-sm text-gray-400">Solicitudes pendientes</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ \App\Models\Solicitud::where('estado','pendiente')->count() }}</p>
        </div>

        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow">
            <p class="text-sm text-gray-400">Productos con stock bajo (&lt;=5)</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ \App\Models\Producto::where('cantidad','<=',5)->count() }}</p>
        </div>
    </div>

    <!-- Footer pequeño -->
    <div class="mt-8 text-sm text-gray-500">
        <p>Usuario: <span class="text-gray-300 font-medium">{{ auth()->user()->email }}</span></p>
        <p class="mt-2">Diseño: Taller Automotriz • &copy; {{ date('Y') }}</p>
    </div>
</x-app-layout>

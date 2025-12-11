<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller Automotriz - Inventario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-black shadow-lg border-b border-red-600">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-red-500">🔧 Taller Automotriz</h1>

            <div class="flex gap-4 text-gray-300">
                <a href="/productos" class="hover:text-red-500">Inventario</a>
                <a href="/dashboard" class="hover:text-red-500">Dashboard</a>

                <form method="POST" action="/logout">
                    @csrf
                    <button class="hover:text-red-500">Salir</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="bg-gray-800 shadow-lg">
        <div class="max-w-7xl mx-auto py-6 px-6">
            <h2 class="text-3xl font-semibold text-red-400">
                {{ $header ?? '' }}
            </h2>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto py-6 px-6">
        {{ $slot }}
    </main>

</body>
</html>

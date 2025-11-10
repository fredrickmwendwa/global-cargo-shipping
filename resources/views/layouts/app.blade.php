<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Global Cargo') }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="font-bold text-xl">{{ config('app.name', 'Global Cargo') }}</a>
            </div>
            <nav class="space-x-4 text-sm">
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                <a href="{{ route('clients.index') }}" class="text-gray-700 hover:text-blue-600">Clients</a>
                <a href="{{ route('ships.index') }}" class="text-gray-700 hover:text-blue-600">Ships</a>
                <a href="{{ route('ports.index') }}" class="text-gray-700 hover:text-blue-600">Ports</a>
                <a href="{{ route('cargo.index') }}" class="text-gray-700 hover:text-blue-600">Cargo</a>
                <a href="{{ route('shipments.index') }}" class="text-gray-700 hover:text-blue-600">Shipments</a>
                <a href="{{ route('crew.index') }}" class="text-gray-700 hover:text-blue-600">Crew</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>

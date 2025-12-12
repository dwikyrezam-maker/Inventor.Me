<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Inventor.Me - Kasir' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-50 font-sans text-gray-800 min-h-screen flex">
    {{-- Sidebar Kasir --}}
    <x-kasir.sidebar />

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col">
        <x-kasir.navbar />
        <main class="flex-1 p-6 bg-gray-100">
            {{ $slot ?? '' }}
        </main>
    </div>
</body>
</html>
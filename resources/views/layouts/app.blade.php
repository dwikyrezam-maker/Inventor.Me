<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Inventor.Me' }}</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="flex bg-gray-100">

    {{-- Sidebar --}}
    <x-sidebar />

    {{-- Right area --}}
    <div class="flex-1 flex flex-col">

        {{-- Navbar --}}
        <x-navbar/>

        {{-- Content --}}
        <main class="p-6">
            {{ $slot }}
        </main>

    </div>

</body>
</html>

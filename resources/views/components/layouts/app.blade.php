@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">
    <x-navbar />

    <main class="w-full flex-1 mx-auto px-4 py-6 sm:px-6 lg:max-w-6xl lg:px-8 lg:py-8">
        <div class="mb-6">
            <x-alert />
        </div>
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>

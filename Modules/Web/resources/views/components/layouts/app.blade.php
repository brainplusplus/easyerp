<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' - '.config('app.name') : config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    @filamentStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-gray-100 font-sans antialiased bg-base-200/50 dark:bg-base-200">
<header class="bg-white shadow" style="background-image: url(https://careers.primajaya.co.id/images/web-header-1980-x-200.png);
        min-height: 200px;">
    <div class="container mx-auto px-4 py-4 flex items-center text-white justify-between">

        <div class="mx-auto px-4 text-center mb-4">
            <h1 class="text-4xl font-bold">Job Listing</h1>
            <p class="mt-4 text-lg">Browse job listings and find the perfect job for you.</p>

        </div>
    </div>
</header>

<section class="bg-white shadow">
    <div class="container mx-auto px-4 py-4 flex items-center text-black justify-between">
        <nav class="space-x-6">
            <a href="{{ route('jobs.index') }}" class="hover:text-blue-600">Beranda</a>
            <a href="#" class="hover:text-blue-600">Tentang</a>
            <a href="#" class="hover:text-blue-600">Layanan</a>
            <a href="#" class="hover:text-blue-600">Kontak</a>
        </nav>
    </div>
</section>
    {{-- MAIN --}}
        {{-- SIDEBAR --}}
<main class="container mx-auto px-4 py-8">

  {{ $slot }}
</main>
<footer class="bg-white shadow mt-10">
    <div class="container mx-auto px-4 py-6 text-center text-gray-500 text-sm">
        &copy; {{date('Y')}} Job Portal PT Prima Jaya Persada Nusantara. Semua Hak Dilindungi.
    </div>
</footer>

    @livewire('notifications')

    @filamentScripts

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>
</html>

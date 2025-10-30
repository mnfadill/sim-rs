<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col lg:flex-row bg-blue-900">
            <!-- KIRI: Logo + Carousel Quotes (Hanya desktop) -->
            <div class="hidden lg:flex flex-col justify-between w-1/2 min-h-screen px-12 py-8 bg-blue-900/90 backdrop-blur-sm">
                <div>
                    <img src="/build/assets/puri-asih.jpeg" alt="Logo Rumah Sakit" class="h-14 mb-6 rounded shadow bg-white ring-2 ring-blue-100">
                    <div class="text-white text-2xl font-bold tracking-wide mb-2">SIM-RS</div>
                    <div class="text-sky-200 font-semibold">Sistem Informasi Manajemen Rumah Sakit</div>
                </div>
                <div class="flex-1 flex flex-col items-center justify-center max-w-md mx-auto">
                    <!-- Quotes carousel pakai Alpine.js (quotes kontrast text) -->
                    <div x-data="{quotes:[
                        'Bekerja keras bagian dari fisik. Bekerja cerdas dari otak. Bekerja ikhlas dari hati.',
                        'Allah menyukai orang yang sabar dan ikhlas. Tersenyumlah saat sedih, tetap memaafkan saat kecewa.',
                        'Kemerdekaan hakiki adalah bila kita tidak diperbudak pujian/dihormati. Kemerdekaan adalah milik orang ikhlas.'
                    ], i:0}"
                        class="py-6 w-full">
                        <div class="mb-4">
                            <svg class="inline w-8 h-8 text-green-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18H7a2 2 0 01-2-2v-5a5 5 0 015-5V5a2 2 0 012-2h.5A2.5 2.5 0 0115 5.5V13a5 5 0 01-5 5z"/></svg>
                        </div>
                        <div class="text-sky-100 text-base font-medium italic min-h-[68px] text-center">
                            <template x-for="(q,idx) in quotes">
                                <span x-show="i === idx" x-text="q" class="block"></span>
                            </template>
                        </div>
                        <div class="flex gap-2 mt-4 justify-center">
                            <template x-for="(q,idx) in quotes">
                                <button x-bind:class="{'bg-green-400': i===idx, 'bg-blue-800': i!==idx}" x-on:click="i=idx" class="h-2 w-5 rounded-full transition-all" :aria-label="'Slide '+(idx+1)"></button>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="text-xs text-sky-200 text-center mb-4">&copy; {{ date('Y') }} Rumah Sakit Anda | v1.0.0</div>
            </div>
            <!-- KANAN: FORM LOGIN -->
            <div class="flex flex-1 items-center justify-center min-h-screen py-6 px-4 sm:px-10 bg-blue-900">
                <div class="w-full sm:max-w-md mx-auto">
                    <div class="mb-8 flex flex-col items-center gap-3 lg:hidden">
                        <img src="/build/assets/puri-asih.jpeg" alt="Logo Rumah Sakit" class="h-12 rounded shadow bg-white ring-1 ring-blue-100">
                        <div class="text-white text-xl font-bold">SIM-RS</div>
                        <span class="text-sky-200 text-base font-semibold">Manajemen Rumah Sakit</span>
                    </div>
                    <div class="bg-blue-100 shadow-lg rounded-2xl px-7 py-8 border border-blue-200">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

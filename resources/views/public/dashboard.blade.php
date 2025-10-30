<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Ringkasan Pasien - SIM-RS</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white dark:bg-gray-900">
        <div class="min-h-screen">
            <header class="bg-white dark:bg-gray-800 shadow-sm">
                <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="/" class="flex items-center gap-3">
                            <img src="/build/assets/puri-asih.jpeg" alt="Logo RS" class="w-10 h-10 rounded object-cover bg-white ring-1 ring-black/5 dark:ring-white/10">
                            <div>
                                <h1 class="text-lg font-semibold text-gray-900 dark:text-gray-100">SIM-RS</h1>
                                <p class="text-xs text-gray-600 dark:text-gray-300">Ringkasan Pasien Harian (Publik)</p>
                            </div>
                        </a>
                        <div class="flex items-center gap-3 sm:gap-4">
                            <form method="GET" class="flex items-center gap-2">
                                <label for="tanggal" class="text-sm text-gray-700 dark:text-gray-300">Tanggal</label>
                                <input id="tanggal" name="tanggal" type="date" value="{{ request('tanggal', now()->toDateString()) }}" class="rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm">
                                <button class="inline-flex items-center px-3 py-2 rounded-md text-white bg-blue-600 hover:bg-blue-700 text-sm">Terapkan</button>
                            </form>
                            <a href="{{ route('login') }}" class="inline-flex items-center px-3 py-2 rounded-md border border-blue-600 text-blue-700 hover:text-white hover:bg-blue-700 dark:text-blue-300 dark:border-blue-400 text-sm">Masuk</a>
                        </div>
                    </div>
                </nav>
            </header>

            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <p class="text-sm text-gray-600 dark:text-gray-300">Pasien Hari Ini</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-gray-100">{{ $kpi['pasien_hari_ini'] }}</p>
                    </div>
                    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <p class="text-sm text-gray-600 dark:text-gray-300">Antrian Aktif</p>
                        <p class="mt-2 text-3xl font-semibold text-blue-700 dark:text-blue-400">{{ $kpi['antrian'] }}</p>
                    </div>
                    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <p class="text-sm text-gray-600 dark:text-gray-300">Kamar Terpakai</p>
                        <p class="mt-2 text-3xl font-semibold text-blue-700 dark:text-blue-400">{{ $kpi['kamar_terpakai'] }}/{{ $kpi['kamar_total'] }}</p>
                    </div>
                    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <p class="text-sm text-gray-600 dark:text-gray-300">Piutang (AR)</p>
                        <p class="mt-2 text-3xl font-semibold text-rose-600 dark:text-rose-400">{{ $kpi['piutang'] }}</p>
                    </div>
                    <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <p class="text-sm text-gray-600 dark:text-gray-300">Stock Kritis</p>
                        <p class="mt-2 text-3xl font-semibold text-amber-600 dark:text-amber-400">{{ $kpi['stock_kritis'] }}</p>
                    </div>
                </div>

                <section class="mt-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M11 14H7v-4h4V6l5 6-5 6v-4z"/></svg>
                            Registrasi Pasien Baru
                        </a>
                        <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-blue-700 border border-blue-600 hover:text-white hover:bg-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17 12h-5v5h-2v-5H5v-2h5V5h2v5h5z"/></svg>
                            Buat Appointment
                        </a>
                        <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-md text-blue-700 border border-blue-600 hover:text-white hover:bg-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M10 17l5-5-5-5v10z"/></svg>
                            Panggil Next Queue
                        </a>
                    </div>
                </section>

                <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <section class="bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                            <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Rincian Pasien per Poli</h2>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($poli as $item)
                                    <div class="p-4 rounded-md bg-blue-50 dark:bg-blue-900/20 ring-1 ring-blue-200/60 dark:ring-blue-800/50">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm text-blue-900 dark:text-blue-200">{{ $item['nama'] }}</p>
                                            <span class="text-lg font-semibold text-blue-700 dark:text-blue-400">{{ $item['jumlah'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <section class="bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                            <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Rincian Pemeriksaan Lab</h2>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($lab as $item)
                                    <div class="p-4 rounded-md bg-blue-50 dark:bg-blue-900/20 ring-1 ring-blue-200/60 dark:ring-blue-800/50">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm text-blue-900 dark:text-blue-200">{{ $item['nama'] }}</p>
                                            <span class="text-lg font-semibold text-blue-700 dark:text-blue-400">{{ $item['jumlah'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>
                </div>

                <section class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow-sm ring-1 ring-black/5 dark:ring-white/10">
                    <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Okupansi Ruangan Rawat Inap</h2>
                        <p class="text-xs text-gray-600 dark:text-gray-300">Hijau: Tersedia · Merah: Penuh</p>
                    </div>
                    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($ruangan as $item)
                            <div class="p-4 rounded-md ring-1 ring-black/5 dark:ring-white/10 {{ $item['penuh'] ? 'bg-rose-50 dark:bg-rose-900/20' : 'bg-blue-50 dark:bg-blue-900/20' }}">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-800 dark:text-gray-200">{{ $item['nama'] }}</p>
                                        <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">Terisi: {{ $item['terisi'] }} / {{ $item['kapasitas'] }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $item['penuh'] ? 'bg-rose-100 text-rose-700 dark:bg-rose-800/40 dark:text-rose-200' : 'bg-blue-100 text-blue-700 dark:bg-blue-800/40 dark:text-blue-200' }}">
                                        {{ $item['penuh'] ? 'Penuh' : 'Tersedia' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </main>
        </div>
    </body>
    </html>



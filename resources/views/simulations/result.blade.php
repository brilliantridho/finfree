<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Simulasi - FinFree</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-teal-50 dark:from-gray-900 dark:via-indigo-950 dark:to-gray-900 min-h-screen font-sans antialiased">
    
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-indigo-100 dark:border-indigo-900">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-teal-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-teal-600 bg-clip-text text-transparent">FinFree</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-28 pb-16 px-6">
        <div class="container mx-auto max-w-5xl">
            
            <!-- Success Icon -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-green-500 to-teal-500 rounded-full mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-teal-600 bg-clip-text text-transparent">
                        Hasil Simulasi Kredit
                    </span>
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Berikut adalah rincian kredit Anda
                </p>
            </div>

            <!-- Result Cards Grid -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                
                <!-- Monthly Payment - Featured Card -->
                <div class="md:col-span-2 bg-gradient-to-br from-indigo-600 via-purple-600 to-teal-600 rounded-3xl shadow-2xl p-8 md:p-12 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-indigo-100 text-sm font-medium mb-2">Cicilan Per Bulan</p>
                            <h2 class="text-5xl md:text-6xl font-bold mb-2">
                                Rp {{ number_format($simulation->monthly_payment, 0, ',', '.') }}
                            </h2>
                            <p class="text-indigo-100">untuk {{ $simulation->tenor_months }} bulan</p>
                        </div>
                        <div class="hidden md:block w-24 h-24 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Item Details -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-indigo-100 dark:border-indigo-900">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Barang</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Jenis</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $simulation->item_type }}</p>
                        </div>
                        @if($simulation->item_name)
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Nama Barang</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $simulation->item_name }}</p>
                        </div>
                        @endif
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Harga Barang</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">Rp {{ number_format($simulation->price, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Uang Muka (DP)</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">Rp {{ number_format($simulation->down_payment, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 border border-teal-100 dark:border-teal-900">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Rincian Keuangan</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Suku Bunga</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $simulation->interest_rate }}% / tahun ({{ $simulation->interest_type }})</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Tenor</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">{{ $simulation->tenor_months }} bulan</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Bunga</p>
                            <p class="text-lg font-semibold text-orange-600 dark:text-orange-400">Rp {{ number_format($simulation->total_interest, 0, ',', '.') }}</p>
                        </div>
                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Pembayaran</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">Rp {{ number_format($simulation->total_payment, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('simulasi.create') }}" class="group px-8 py-4 bg-gradient-to-r from-indigo-600 to-teal-600 hover:from-indigo-700 hover:to-teal-700 text-white font-bold rounded-xl shadow-2xl shadow-indigo-500/40 transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Simulasi Ulang</span>
                </a>
                <a href="/" class="px-8 py-4 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold rounded-xl border-2 border-indigo-200 dark:border-indigo-800 hover:border-indigo-400 dark:hover:border-indigo-600 transition-all duration-300 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <!-- Info Banner -->
            <div class="mt-12 bg-gradient-to-r from-blue-50 to-teal-50 dark:from-blue-900/20 dark:to-teal-900/20 rounded-2xl p-8 border border-blue-200 dark:border-blue-800">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 dark:text-white mb-2">Catatan Penting</h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                            Hasil simulasi ini hanya sebagai referensi dan dapat berbeda dengan perhitungan aktual dari lembaga keuangan. 
                            Untuk informasi lebih detail dan akurat, silakan konsultasikan dengan pihak bank atau lembaga pembiayaan terkait.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 border-t border-indigo-100 dark:border-indigo-900 py-8">
        <div class="container mx-auto px-6 text-center">
            <p class="text-gray-600 dark:text-gray-400">&copy; 2026 FinFree. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

</body>
</html>

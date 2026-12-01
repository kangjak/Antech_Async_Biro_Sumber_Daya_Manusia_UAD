<!-- Hero Section -->
<section id="beranda" class="relative pt-32 pb-20 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="space-y-6">
                    <p class="text-sm font-semibold text-orange-600 uppercase tracking-wider">
                        Sistem Informasi Kepegawaian
                    </p>
                    
                    <h1 class="text-6xl lg:text-7xl font-bold leading-tight text-gray-900">
                        Satu Sistem untuk Mengelola Seluruh Perjalanan SDM
                    </h1>
                    
                    <p class="text-xl text-gray-600 leading-relaxed max-w-lg">
                        Informasi dan administrasi kepegawaian BSDM dalam satu platform terpusat, terstruktur, dan terintegrasi.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gray-900 text-white font-semibold rounded-lg hover:bg-gray-800 transition">
                            Ke Dashboard
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition">
                            Masuk ke Antech Async
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                        <a href="#tentang" class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-gray-900 font-semibold rounded-lg hover:border-gray-900 transition">
                            Jelajahi Sistem
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right: Visual -->
            <div class="relative hidden lg:block">
                <div class="space-y-6">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 space-y-4">
                        <p class="text-sm font-semibold text-gray-900">Profil Karyawan</p>
                        <div class="space-y-3 text-sm text-gray-600">
                            <div class="flex justify-between">
                                <span>NIP</span>
                                <span class="text-gray-900 font-medium">198503122018012001</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Kategori</span>
                                <span class="text-gray-900 font-medium">Dosen</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Unit Kerja</span>
                                <span class="text-gray-900 font-medium">FTIK</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 space-y-4">
                        <p class="text-sm font-semibold text-gray-900">Status Pengajuan</p>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                <span class="text-gray-700">Cuti — Disetujui</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-yellow-600 rounded-full"></span>
                                <span class="text-gray-700">Promosi — Menunggu</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                <span class="text-gray-700">Pelatihan — Draft</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

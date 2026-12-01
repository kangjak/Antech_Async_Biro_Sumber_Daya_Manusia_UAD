<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-3 gap-8 mb-8">
            <!-- Brand -->
            <div>
                <h3 class="text-2xl font-bold text-white mb-4">Antech Async</h3>
                <p class="text-gray-400 leading-relaxed">
                    Sistem Informasi Kepegawaian dan Manajemen Sumber Daya Manusia untuk Biro Sumber Daya Manusia, Universitas Ahmad Dahlan.
                </p>
            </div>

            <!-- Navigation -->
            <div>
                <h4 class="text-white font-semibold mb-4">Navigasi</h4>
                <ul class="space-y-2">
                    <li><a href="#beranda" class="hover:text-orange-400 transition">Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-orange-400 transition">Tentang</a></li>
                    <li><a href="#modul" class="hover:text-orange-400 transition">Modul Sistem</a></li>
                    <li><a href="#alur" class="hover:text-orange-400 transition">Alur Kerja</a></li>
                    <li><a href="#keamanan" class="hover:text-orange-400 transition">Keamanan</a></li>
                </ul>
            </div>

            <!-- Info -->
            <div>
                <h4 class="text-white font-semibold mb-4">Informasi</h4>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Biro Sumber Daya Manusia<br>
                    Universitas Ahmad Dahlan<br>
                    Yogyakarta, Indonesia
                </p>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} Antech Async. Sistem Informasi Kepegawaian BSDM UAD.
            </p>
            <div class="flex gap-6">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-orange-400 text-sm transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-400 hover:text-orange-400 text-sm transition">Masuk</a>
                    <a href="{{ route('register') }}" class="text-gray-400 hover:text-orange-400 text-sm transition">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</footer>

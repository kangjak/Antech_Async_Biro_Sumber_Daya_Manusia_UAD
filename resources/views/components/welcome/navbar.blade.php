<!-- Navbar - Sticky with glassmorphism -->
<nav x-data="{ open: false }" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" :class="$scroll > 50 ? 'bg-white/80 backdrop-blur-md shadow-sm' : 'bg-transparent'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 font-bold text-xl text-gray-900">
                Antech Async
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#beranda" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition">Beranda</a>
                <a href="#tentang" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition">Tentang</a>
                <a href="#modul" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition">Modul Sistem</a>
                <a href="#alur" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition">Alur Kerja</a>
                <a href="#keamanan" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition">Keamanan</a>
            </div>

            <!-- CTA Button -->
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition px-4 py-2">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="md:hidden p-2 text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="open" x-transition class="md:hidden pb-4 space-y-2 border-t border-gray-100">
            <a href="#beranda" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Beranda</a>
            <a href="#tentang" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Tentang</a>
            <a href="#modul" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Modul Sistem</a>
            <a href="#alur" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Alur Kerja</a>
            <a href="#keamanan" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Keamanan</a>
            <div class="flex gap-3 px-4 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center px-4 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 text-sm font-medium text-white bg-orange-600 rounded-lg hover:bg-orange-700">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('navScroll', () => ({
            scroll: 0,
            init() {
                window.addEventListener('scroll', () => {
                    this.scroll = window.scrollY;
                });
            }
        }));
    });
</script>

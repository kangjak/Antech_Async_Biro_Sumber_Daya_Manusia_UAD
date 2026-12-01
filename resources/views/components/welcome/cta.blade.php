<!-- Final CTA Section -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-900 text-white">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6">
            Bangun Pengelolaan SDM yang Lebih Terstruktur
        </h2>
        <p class="text-lg text-gray-400 mb-10">
            Mulai gunakan Antech Async sebagai lingkungan pengelolaan informasi kepegawaian dan manajemen sumber daya manusia BSDM Universitas Ahmad Dahlan.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition">
                    Ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 bg-orange-600 text-white font-semibold rounded-lg hover:bg-orange-700 transition">
                    Masuk ke Sistem
                </a>
            @endauth
        </div>
    </div>
</section>
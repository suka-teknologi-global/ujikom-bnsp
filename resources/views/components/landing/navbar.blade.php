<nav x-data="{ open: false }" class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('assets/logo-stg.png') }}" alt="PT Suka Teknologi Global" class="h-10 w-auto">
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#home" class="text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm">Home</a>
                <a href="#tentang" class="text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm">Tentang Kami</a>
                <a href="#program" class="text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm">Program Uji Kompetensi</a>
                <a href="#mitra" class="text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm">Mitra</a>
                <a href="#kontak" class="text-gray-700 hover:text-blue-600 font-medium transition-colors text-sm">Kontak</a>
            </div>

            <!-- CTA Button -->
            <div class="hidden md:flex items-center">
                <a href="{{ route('pendaftaran.index') }}"
                   class="inline-flex items-center px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-full shadow transition-colors gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Daftar
                </a>
            </div>

            <!-- Mobile Hamburger -->
            <button @click="open = !open" class="md:hidden p-2 rounded-md text-gray-600 hover:text-blue-600 focus:outline-none">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="md:hidden bg-white border-t border-gray-100 px-4 pt-3 pb-4 space-y-2" style="display:none;">
        <a href="#home" @click="open=false" class="block py-2 text-gray-700 hover:text-blue-600 font-medium text-sm">Home</a>
        <a href="#tentang" @click="open=false" class="block py-2 text-gray-700 hover:text-blue-600 font-medium text-sm">Tentang Kami</a>
        <a href="#program" @click="open=false" class="block py-2 text-gray-700 hover:text-blue-600 font-medium text-sm">Program Uji Kompetensi</a>
        <a href="#mitra" @click="open=false" class="block py-2 text-gray-700 hover:text-blue-600 font-medium text-sm">Mitra</a>
        <a href="#kontak" @click="open=false" class="block py-2 text-gray-700 hover:text-blue-600 font-medium text-sm">Kontak</a>
        <a href="{{ route('pendaftaran.index') }}"
           class="block mt-3 px-5 py-2 bg-blue-600 text-white text-sm font-semibold rounded-full text-center shadow">
            Daftar
        </a>
    </div>
</nav>

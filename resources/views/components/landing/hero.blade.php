<section id="home"
    class="relative bg-gradient-to-br from-blue-50 via-indigo-50 to-white py-20 lg:py-28 overflow-hidden">
    <!-- Decorative circles -->
    <div
        class="absolute top-0 right-0 w-96 h-96 bg-blue-100 rounded-full -translate-y-1/3 translate-x-1/3 opacity-40 blur-3xl pointer-events-none">
    </div>
    <div
        class="absolute bottom-0 left-0 w-72 h-72 bg-indigo-100 rounded-full translate-y-1/3 -translate-x-1/3 opacity-40 blur-3xl pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Left Column – Image -->
            <div class="flex justify-center order-2 lg:order-1">
                <div class="relative">
                    <div class="absolute inset-0 bg-blue-600 rounded-3xl rotate-3 opacity-10"></div>
                    <img src="{{ asset('assets/undraw_secure-server_01so.svg') }}" alt="Teknologi Informasi"
                        class="relative rounded-3xl shadow-2xl w-full max-w-md object-cover">
                </div>
            </div>

            <!-- Right Column – Headline + CTA -->
            <div class="order-1 lg:order-2" x-data="heroHeadline()">
                <div
                    class="inline-flex items-center gap-2 bg-blue-100 text-blue-700 text-xs font-semibold px-4 py-1 rounded-full mb-6">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    Sertifikasi Uji Kompetensi Keahlian
                </div>

                <div class="leading-tight mb-3">
                    <!-- Animated headline word -->
                    <div class="relative overflow-hidden h-12 lg:h-16">
                        <template x-for="(h, i) in headlines" :key="i">
                            <span x-show="current === i" x-transition:enter="transition-all duration-500 ease-out"
                                x-transition:enter-start="opacity-0 -translate-y-8"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition-all duration-300 ease-in"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-8" x-text="h"
                                class="absolute inset-x-0 text-4xl lg:text-5xl font-extrabold text-blue-600">
                            </span>
                        </template>
                    </div>
                    <!-- Static part -->
                    <p class="text-4xl lg:text-5xl font-extrabold text-gray-900">
                        <span class="text-gray-800">SDM yang kompeten</span><br>
                        <span class="text-gray-600 text-3xl lg:text-4xl font-bold">untuk menghadapi tantangan
                            digital.</span>
                    </p>
                </div>

                <p class="text-gray-500 text-base lg:text-lg mt-6 leading-relaxed max-w-lg">
                    PT Suka Teknologi Global menghadirkan program Uji Kompetensi Keahlian untuk mempersiapkan SDM unggul
                    di era transformasi digital.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="#kontak"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-full shadow-lg transition-colors">
                        Pelajari Lebih Lanjut
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                    <a href="{{ route('pendaftaran.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold rounded-full transition-colors">
                        Daftar Sekarang
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex flex-wrap gap-8 mt-10">
                    <div>
                        <p class="text-2xl font-extrabold text-blue-600">500+</p>
                        <p class="text-xs text-gray-500 font-medium">Peserta Tersertifikasi</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-blue-600">50+</p>
                        <p class="text-xs text-gray-500 font-medium">Instansi Mitra</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-blue-600">10+</p>
                        <p class="text-xs text-gray-500 font-medium">Skema Kompetensi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function heroHeadline() {
        return {
            current: 0,
            headlines: ['Kembangkan', 'Tingkatkan', 'Wujudkan'],
            init() {
                setInterval(() => {
                    this.current = (this.current + 1) % this.headlines.length;
                }, 3000);
            }
        }
    }
</script>

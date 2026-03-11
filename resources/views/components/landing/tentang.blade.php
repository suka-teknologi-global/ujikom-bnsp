<section id="tentang" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Text Content -->
            <div>
                <span class="inline-block text-blue-600 text-xs font-bold uppercase tracking-widest mb-3">Tentang Kami</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 leading-tight mb-6">
                    PT Suka Teknologi Global
                </h2>
                <p class="text-gray-600 text-base leading-relaxed mb-6">
                    PT Suka Teknologi Global adalah perusahaan yang bergerak di bidang teknologi informasi yang menyediakan berbagai layanan, termasuk pengembangan IT, konsultasi teknologi, dan pelatihan berbasis sertifikasi.
                </p>
                <p class="text-gray-600 text-base leading-relaxed mb-8">
                    Dengan pengalaman dan keahlian yang luas, kami telah membantu banyak klien dalam mencapai tujuan bisnis mereka melalui solusi teknologi yang inovatif dan efektif.
                </p>

                <!-- Feature list -->
                <ul class="space-y-3">
                    @foreach (['Pengembangan Sistem IT Profesional', 'Konsultasi & Transformasi Digital', 'Pelatihan & Sertifikasi BNSP', 'Solusi Inovatif & Terukur'] as $item)
                        <li class="flex items-center gap-3 text-gray-700 text-sm font-medium">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Visual Block -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-blue-600 rounded-3xl p-8 flex flex-col justify-between text-white shadow-xl">
                    <svg class="w-10 h-10 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    <div>
                        <p class="text-3xl font-extrabold">10+</p>
                        <p class="text-blue-200 text-sm font-medium">Tahun Pengalaman</p>
                    </div>
                </div>
                <div class="bg-indigo-50 rounded-3xl p-8 flex flex-col justify-between shadow">
                    <svg class="w-10 h-10 mb-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <div>
                        <p class="text-3xl font-extrabold text-gray-900">500+</p>
                        <p class="text-gray-500 text-sm font-medium">Peserta Tersertifikasi</p>
                    </div>
                </div>
                <div class="bg-indigo-50 rounded-3xl p-8 flex flex-col justify-between shadow">
                    <svg class="w-10 h-10 mb-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <div>
                        <p class="text-3xl font-extrabold text-gray-900">50+</p>
                        <p class="text-gray-500 text-sm font-medium">Instansi Mitra</p>
                    </div>
                </div>
                <div class="bg-blue-600 rounded-3xl p-8 flex flex-col justify-between text-white shadow-xl">
                    <svg class="w-10 h-10 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    <div>
                        <p class="text-3xl font-extrabold">100%</p>
                        <p class="text-blue-200 text-sm font-medium">Berstandar BNSP</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

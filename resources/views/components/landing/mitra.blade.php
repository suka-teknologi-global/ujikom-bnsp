@props(['instansis'])

<section id="mitra" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center mb-14">
            <span class="inline-block text-blue-600 text-xs font-bold uppercase tracking-widest mb-3">Mitra Kami</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mb-4">Instansi yang Bermitra</h2>
            <p class="text-gray-500 max-w-xl mx-auto text-base">
                Kami berkolaborasi dengan berbagai instansi terpercaya untuk menghadirkan program kompetensi terbaik.
            </p>
        </div>

        @if($instansis->count() > 0)
            <!-- Logo Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                @foreach($instansis as $instansi)
                    <div class="group bg-gray-50 hover:bg-blue-50 border border-gray-100 hover:border-blue-200 rounded-2xl flex flex-col items-center justify-center p-5 transition-all shadow-sm hover:shadow-md">
                        @if($instansi->profile_instansi)
                            <img src="{{ asset('storage/' . $instansi->profile_instansi) }}"
                                 alt="{{ $instansi->nama_instansi }}"
                                 class="h-14 w-auto object-contain mb-3 grayscale group-hover:grayscale-0 transition-all">
                        @else
                            <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center mb-3">
                                <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        @endif
                        <p class="text-center text-gray-600 text-xs font-medium leading-tight group-hover:text-blue-700 transition-colors">
                            {{ $instansi->nama_instansi }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <p class="text-gray-400">Informasi mitra akan segera ditampilkan.</p>
            </div>
        @endif
    </div>
</section>

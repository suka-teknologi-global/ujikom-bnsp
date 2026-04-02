@props(['ujiKompetensis', 'programs'])

<section id="program" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center mb-14">
            <span class="inline-block text-blue-600 text-xs font-bold uppercase tracking-widest mb-3">Program Kami</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mb-4">Program Uji Kompetensi</h2>
            <p class="text-gray-500 max-w-2xl mx-auto text-base">
                Dapatkan pengakuan kompetensi profesional Anda melalui program uji kompetensi bersertifikat BNSP yang kami selenggarakan.
            </p>
        </div>

        <!-- Uji Kompetensi Cards -->
        @if($ujiKompetensis->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            @foreach($ujiKompetensis as $ujik)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow overflow-hidden flex flex-col">
                <!-- Card Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 pt-6 pb-8 relative">
                    <div class="absolute top-4 right-4">
                        @if($ujik->status_uji === 'dibuka')
                        <span class="inline-block bg-green-400 text-white text-xs font-bold px-3 py-1 rounded-full">Dibuka</span>
                        @elseif($ujik->status_uji === 'berjalan')
                        <span class="inline-block bg-yellow-400 text-white text-xs font-bold px-3 py-1 rounded-full">Berjalan</span>
                        @else
                        <span class="inline-block bg-red-400 text-white text-xs font-bold px-3 py-1 rounded-full">Ditutup</span>
                        @endif
                    </div>
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-white font-bold text-lg leading-snug">{{ $ujik->skema }}</h3>
                    @if($ujik->program)
                    <p class="text-blue-200 text-xs mt-1 font-medium">{{ $ujik->program->nama_program }}</p>
                    @endif
                </div>

                <!-- Card Body -->
                <div class="px-6 py-5 flex flex-col flex-1">
                    <div class="flex items-center gap-2 text-gray-500 text-xs mb-2">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                        </svg>
                        Kode: <span class="font-semibold text-gray-700">{{ $ujik->kode_uji }}</span>
                    </div>
                    @if($ujik->waktu_uji)
                    <div class="flex items-center gap-2 text-gray-500 text-xs mb-2">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ \Carbon\Carbon::parse($ujik->waktu_uji)->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                    @endif

                    @if($ujik->instansi_id)
                    <div class="flex items-center gap-2 text-gray-500 text-xs mb-4">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                        Instansi: <span class="font-semibold text-gray-700">{{ $ujik->instansi->nama_instansi }}</span>
                    </div>
                    @endif

                    <div class="mt-auto">
                        @if($ujik->status_uji !== 'ditutup')
                        <a href="{{ route('pendaftaran.index') }}"
                            class="block w-full text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors">
                            Daftar Sekarang
                        </a>
                        @else
                        <button disabled
                            class="block w-full text-center px-4 py-2 bg-gray-200 text-gray-400 text-sm font-semibold rounded-xl cursor-not-allowed">
                            Pendaftaran Ditutup
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-white rounded-2xl shadow mb-16">
            <svg class="w-14 h-14 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <p class="text-gray-400 font-medium">Belum ada jadwal uji kompetensi saat ini.</p>
            <p class="text-gray-400 text-sm mt-1">Pantau terus halaman ini untuk informasi terkini.</p>
        </div>
        @endif

        <!-- Divider -->
        <div class="flex items-center gap-4 mb-12">
            <div class="flex-1 h-px bg-gray-200"></div>
            <h3 class="text-xl font-extrabold text-gray-800 text-center whitespace-nowrap">Program yang Kami Tawarkan</h3>
            <div class="flex-1 h-px bg-gray-200"></div>
        </div>

        <!-- Program Cards -->
        @if($programs->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($programs as $program)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-shadow p-6 flex flex-col">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <h4 class="text-gray-900 font-bold text-sm mb-1">{{ $program->nama_program }}</h4>
                @if($program->nama_program_in_en)
                <p class="text-gray-400 text-xs mb-3 italic">{{ $program->nama_program_in_en }}</p>
                @endif
                @if($program->code_program)
                <p class="text-indigo-600 text-xs font-semibold mb-4">Kode: {{ $program->code_program }}</p>
                @endif

                <div class="mt-auto">
                    <a href="{{ route('pendaftaran.index') }}"
                        class="block w-full text-center px-3 py-2 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white text-xs font-semibold rounded-xl transition-colors">
                        Daftar Program
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
            <p>Belum ada program yang tersedia.</p>
        </div>
        @endif
    </div>
</section>
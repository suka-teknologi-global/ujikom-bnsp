<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PT Suka Teknologi Global - Uji Kompetensi Berbasis BNSP untuk SDM Kompeten di Era Digital">
    <title>PT Suka Teknologi Global | Uji Kompetensi BNSP</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/favicon-stg.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-white text-gray-800 antialiased">

    {{-- Navbar --}}
    <x-landing.navbar />

    {{-- Hero --}}
    <x-landing.hero />

    {{-- Tentang Kami --}}
    <x-landing.tentang />

    {{-- Program & Uji Kompetensi --}}
    <x-landing.program
        :ujiKompetensis="$ujiKompetensis"
        :programs="$programs" />

    {{-- Mitra --}}
    <x-landing.mitra
        :instansis="$instansis" />

    {{-- Kontak --}}
    <x-landing.kontak />

    {{-- Footer --}}
    <x-landing.footer />

    {{-- Smooth scroll for anchor links --}}
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>

</html>
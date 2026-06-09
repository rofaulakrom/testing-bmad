<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hirata Insan Mandiri') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <nav x-data="{ open: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)" 
         :class="{'bg-white shadow-md': scrolled, 'bg-white/80 backdrop-blur-md border-b border-gray-100': !scrolled}"
         class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <!-- Logo -->
                        <div class="w-10 h-10 bg-brand-blue rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-sm group-hover:bg-brand-orange transition-colors">H</div>
                        <span class="font-jakarta font-bold text-2xl text-brand-blue tracking-tight">Hirata</span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:gap-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium hover:text-brand-orange transition-colors {{ request()->routeIs('home') ? 'text-brand-orange font-semibold' : 'text-gray-600' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium hover:text-brand-orange transition-colors {{ request()->routeIs('about') ? 'text-brand-orange font-semibold' : 'text-gray-600' }}">Profil Perusahaan</a>
                    <a href="{{ route('services') }}" class="text-sm font-medium hover:text-brand-orange transition-colors {{ request()->routeIs('services') ? 'text-brand-orange font-semibold' : 'text-gray-600' }}">Layanan IT</a>
                    <a href="{{ route('home') }}#contact" class="px-6 py-2.5 bg-brand-orange text-white text-sm font-semibold rounded-lg hover:bg-orange-600 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">Hubungi Kami</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex items-center md:hidden">
                    <button @click="open = !open" class="text-gray-600 hover:text-brand-orange focus:outline-none p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.away="open = false"
             class="md:hidden bg-white shadow-xl absolute w-full border-t border-gray-100" style="display: none;">
            <div class="px-4 pt-4 pb-6 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-3 text-base font-medium rounded-lg hover:bg-gray-50 transition-colors {{ request()->routeIs('home') ? 'text-brand-orange bg-orange-50/50' : 'text-gray-700' }}">Beranda</a>
                <a href="{{ route('about') }}" class="block px-4 py-3 text-base font-medium rounded-lg hover:bg-gray-50 transition-colors {{ request()->routeIs('about') ? 'text-brand-orange bg-orange-50/50' : 'text-gray-700' }}">Profil Perusahaan</a>
                <a href="{{ route('services') }}" class="block px-4 py-3 text-base font-medium rounded-lg hover:bg-gray-50 transition-colors {{ request()->routeIs('services') ? 'text-brand-orange bg-orange-50/50' : 'text-gray-700' }}">Layanan IT</a>
                <div class="pt-4 px-4">
                    <a href="{{ route('home') }}#contact" class="block w-full text-center px-4 py-3 border border-transparent rounded-lg shadow-md text-base font-semibold text-white bg-brand-orange hover:bg-orange-600 transition-colors">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-brand-blue text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-brand-blue font-bold text-xl shadow-sm">H</div>
                        <span class="font-jakarta font-bold text-2xl tracking-tight">Hirata</span>
                    </div>
                    <p class="text-blue-100/80 mb-8 max-w-sm leading-relaxed">
                        Mitra integrasi enterprise dan solusi IT terpercaya untuk transformasi digital bisnis Anda sejak tahun 2010.
                    </p>
                    <div class="flex gap-4">
                        <!-- Social placeholders -->
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand-orange transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand-orange transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>
                </div>
                <div class="md:col-span-3">
                    <h3 class="font-jakarta font-semibold text-lg mb-6">Tautan Cepat</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('home') }}" class="text-blue-100/80 hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="text-blue-100/80 hover:text-white transition-colors">Profil Perusahaan</a></li>
                        <li><a href="{{ route('services') }}" class="text-blue-100/80 hover:text-white transition-colors">Layanan IT</a></li>
                    </ul>
                </div>
                <div class="md:col-span-4">
                    <h3 class="font-jakarta font-semibold text-lg mb-6">Hubungi Kami</h3>
                    <ul class="space-y-5 text-blue-100/80">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 shrink-0 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Jl. Jend. Sudirman No. Kav 21, Jakarta Selatan 12920, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>contact@hirata.id</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>+62 21 1234 5678</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-blue-100/60 text-sm">© {{ date('Y') }} PT Hirata Insan Mandiri. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-6 text-sm text-blue-100/60">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

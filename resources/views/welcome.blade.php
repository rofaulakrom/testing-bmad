<x-guest-layout>
    <!-- Hero Section -->
    <div class="relative bg-brand-blue overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-blue to-blue-900 opacity-90"></div>
            <!-- Decorative pattern -->
            <svg class="absolute right-0 h-full w-1/2 text-white/5" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
              <polygon points="50,0 100,0 50,100 0,100" />
            </svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 lg:py-48 flex flex-col items-center text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-jakarta font-bold text-white mb-6 leading-tight max-w-4xl tracking-tight">
                Integrasi Enterprise untuk <span class="text-brand-orange">Transformasi Digital</span> Bisnis Anda
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mb-10 leading-relaxed">
                Kami menyediakan solusi TI kelas dunia, dari infrastruktur cloud hingga pengembangan perangkat lunak kustom.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#services" class="px-8 py-4 bg-brand-orange text-white rounded-lg font-semibold text-lg hover:bg-orange-600 transition-colors shadow-lg hover:-translate-y-1 transform">Pelajari Solusi Kami</a>
                <a href="{{ route('about') }}" class="px-8 py-4 bg-white/10 text-white rounded-lg font-semibold text-lg hover:bg-white/20 transition-colors border border-white/20 backdrop-blur-sm">Profil Perusahaan</a>
            </div>
        </div>
    </div>

    <!-- Services Summary -->
    <section id="services" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-jakarta font-bold text-gray-900 mb-4 tracking-tight">Solusi Bisnis Kami</h2>
                <div class="w-20 h-1 bg-brand-orange mx-auto rounded-full mb-6"></div>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Meningkatkan efisiensi operasional melalui teknologi mutakhir yang disesuaikan dengan kebutuhan Anda.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($services as $service)
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-brand-blue/10 text-brand-blue rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Icon Placeholder -->
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-jakarta font-bold text-gray-900 mb-3">{{ $service->name }}</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">{{ $service->short_desc }}</p>
                    <a href="{{ route('services') }}#{{ $service->slug }}" class="text-brand-orange font-semibold flex items-center gap-2 group-hover:gap-3 transition-all">
                        Baca Selengkapnya
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                @empty
                <!-- Fallback content if DB is empty -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-brand-blue/10 text-brand-blue rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-jakarta font-bold text-gray-900 mb-3">Manajemen Infrastruktur Cloud</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Penyediaan server, migrasi data, dan keamanan jaringan berbasis cloud computing untuk perusahaan besar.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-brand-blue/10 text-brand-blue rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-jakarta font-bold text-gray-900 mb-3">Pengembangan Perangkat Lunak</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Pembuatan aplikasi web dan mobile kustom yang dirancang khusus untuk alur kerja perusahaan Anda.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                    <div class="w-14 h-14 bg-brand-blue/10 text-brand-blue rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-jakarta font-bold text-gray-900 mb-3">Keamanan Siber Enterprise</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Audit keamanan komprehensif, perlindungan titik akhir, dan kepatuhan regulasi data untuk mitigasi risiko.</p>
                </div>
                @endforelse
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-brand-blue font-semibold hover:text-blue-800 transition-colors">
                    Lihat Semua Layanan Kami
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Portfolio Summary -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-jakarta font-bold text-gray-900 mb-4 tracking-tight">Kisah Sukses</h2>
                    <div class="w-20 h-1 bg-brand-orange rounded-full mb-6"></div>
                    <p class="text-lg text-gray-600">Portofolio proyek integrasi dan pengembangan yang telah kami tuntaskan untuk klien multinasional.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($portfolios as $portfolio)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="h-48 bg-gray-200 relative overflow-hidden">
                        <!-- Placeholder image -->
                        <div class="absolute inset-0 bg-brand-blue/5 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="text-sm font-semibold text-brand-orange mb-2">{{ $portfolio->client_name }} &bull; {{ $portfolio->category }}</div>
                        <h3 class="text-xl font-jakarta font-bold text-gray-900 mb-4 group-hover:text-brand-blue transition-colors">{{ $portfolio->title }}</h3>
                        <p class="text-gray-600 line-clamp-3">{{ $portfolio->description }}</p>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12 text-gray-500">
                    Belum ada portofolio yang dipublikasikan saat ini.
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section id="contact" class="py-24 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-brand-orange/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-brand-blue/5 rounded-full blur-3xl"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <div class="bg-brand-blue p-10 lg:p-12 text-white flex flex-col justify-between">
                        <div>
                            <h3 class="font-jakarta text-3xl font-bold mb-4">Mari Berkolaborasi</h3>
                            <p class="text-blue-100 mb-8 leading-relaxed">Tinggalkan pesan Anda, dan tim konsultan IT kami akan menghubungi Anda dalam waktu 1x24 jam kerja.</p>
                            
                            <ul class="space-y-6">
                                <li class="flex items-start gap-4">
                                    <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold mb-1">Kunjungi Kantor Kami</h4>
                                        <p class="text-blue-200 text-sm leading-relaxed">Jl. Jend. Sudirman No. Kav 21<br>Jakarta Selatan 12920</p>
                                    </div>
                                </li>
                                <li class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold mb-1">Email</h4>
                                        <p class="text-blue-200 text-sm">contact@hirata.id</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="p-10 lg:p-12" x-data="{ submitting: false }">
                        @if(session('success'))
                            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Berhasil Terkirim!</h4>
                                <p class="text-gray-600 text-sm leading-relaxed">{{ session('success') }}</p>
                                <a href="{{ route('home') }}" class="mt-6 inline-block text-brand-blue font-semibold hover:text-blue-800">Kirim pesan baru</a>
                            </div>
                        @else
                            <form action="{{ route('leads.store') }}" method="POST" @submit="submitting = true" class="space-y-6">
                                @csrf
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-brand-blue focus:ring-brand-blue shadow-sm bg-gray-50 focus:bg-white transition-colors" placeholder="John Doe">
                                    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Perusahaan</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-brand-blue focus:ring-brand-blue shadow-sm bg-gray-50 focus:bg-white transition-colors" placeholder="john@perusahaan.com">
                                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan (Opsional)</label>
                                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}" class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-brand-blue focus:ring-brand-blue shadow-sm bg-gray-50 focus:bg-white transition-colors" placeholder="PT Maju Bersama">
                                    @error('company_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="service_interest" class="block text-sm font-medium text-gray-700 mb-2">Kategori Kebutuhan IT</label>
                                    <select name="service_interest" id="service_interest" class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-brand-blue focus:ring-brand-blue shadow-sm bg-gray-50 focus:bg-white transition-colors">
                                        <option value="">Pilih Kategori...</option>
                                        <option value="Manajemen Infrastruktur Cloud" {{ old('service_interest') == 'Manajemen Infrastruktur Cloud' ? 'selected' : '' }}>Manajemen Infrastruktur Cloud</option>
                                        <option value="Pengembangan Perangkat Lunak" {{ old('service_interest') == 'Pengembangan Perangkat Lunak' ? 'selected' : '' }}>Pengembangan Perangkat Lunak</option>
                                        <option value="Keamanan Siber Enterprise" {{ old('service_interest') == 'Keamanan Siber Enterprise' ? 'selected' : '' }}>Keamanan Siber Enterprise</option>
                                        <option value="Lainnya" {{ old('service_interest') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('service_interest')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Kebutuhan IT / Pesan</label>
                                    <textarea name="message" id="message" rows="4" required class="w-full px-4 py-3 rounded-lg border-gray-200 focus:border-brand-blue focus:ring-brand-blue shadow-sm bg-gray-50 focus:bg-white transition-colors resize-none" placeholder="Ceritakan singkat kebutuhan IT Anda...">{{ old('message') }}</textarea>
                                    @error('message')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <button type="submit" :disabled="submitting" class="w-full bg-brand-orange text-white font-semibold py-3.5 px-6 rounded-lg hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-orange shadow-md transition-all disabled:opacity-70 flex items-center justify-center gap-2">
                                    <span x-show="!submitting">Kirim Permintaan Konsultasi</span>
                                    <span x-show="submitting" style="display: none;">Mengirim pesan...</span>
                                    <svg x-show="submitting" style="display: none;" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>

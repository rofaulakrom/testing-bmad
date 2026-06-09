<x-guest-layout>
    <!-- Header -->
    <div class="bg-brand-blue pt-12 pb-24 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-brand-blue to-blue-900 opacity-90"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mt-12">
            <h1 class="text-4xl md:text-5xl font-jakarta font-bold text-white mb-6 tracking-tight">Layanan IT Enterprise</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">Solusi teknologi komprehensif untuk mengakselerasi transformasi digital bisnis Anda.</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 -mt-16 relative z-10">
        <div class="space-y-16">
            @forelse($services as $index => $service)
            <div id="{{ $service->slug }}" class="bg-white rounded-2xl shadow-xl overflow-hidden flex flex-col md:flex-row {{ $index % 2 == 1 ? 'md:flex-row-reverse' : '' }}">
                <div class="md:w-1/2 p-10 md:p-16 flex flex-col justify-center">
                    <div class="w-14 h-14 bg-brand-orange/10 text-brand-orange rounded-xl flex items-center justify-center mb-8">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h2 class="text-3xl font-jakarta font-bold text-gray-900 mb-6">{{ $service->name }}</h2>
                    <div class="prose prose-lg text-gray-600 mb-8">
                        {!! nl2br(e($service->full_desc)) !!}
                    </div>
                    <a href="{{ route('home') }}#contact" class="inline-flex items-center gap-2 text-brand-orange font-semibold hover:text-orange-700 transition-colors">
                        Konsultasikan Kebutuhan Ini
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                <div class="md:w-1/2 bg-gray-100 relative min-h-[300px]">
                    <!-- Image Placeholder -->
                    <div class="absolute inset-0 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                        <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm p-16 text-center text-gray-500">
                Daftar layanan sedang diperbarui. Silakan kembali lagi nanti.
            </div>
            @endforelse
        </div>
    </div>
</x-guest-layout>

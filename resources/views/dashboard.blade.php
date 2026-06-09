<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold">Ringkasan Sistem</h3>
                        <p class="text-sm text-gray-500">Selamat datang, Admin. Berikut ringkasan situs Hirata Insan Mandiri.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-primary">{{ $portfoliosCount }}</span>
                        <p class="text-sm">Total Portofolio</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Prospek Masuk (Leads)</h3>
                    @if($leads->isEmpty())
                        <p class="text-gray-500">Belum ada prospek masuk.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b dark:border-gray-700 text-sm uppercase text-gray-500">
                                        <th class="p-3">Tanggal</th>
                                        <th class="p-3">Nama</th>
                                        <th class="p-3">Instansi</th>
                                        <th class="p-3">Layanan</th>
                                        <th class="p-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leads as $lead)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750">
                                        <td class="p-3 text-sm">{{ $lead->created_at->format('d M Y') }}</td>
                                        <td class="p-3 font-semibold">{{ $lead->name }}<br><span class="text-xs text-gray-500 font-normal">{{ $lead->email }}</span></td>
                                        <td class="p-3 text-sm">{{ $lead->company_name ?? '-' }}</td>
                                        <td class="p-3 text-sm">{{ $lead->service_interest ?? 'Umum' }}</td>
                                        <td class="p-3">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $lead->status == 'new' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800' }}">
                                                {{ ucfirst($lead->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

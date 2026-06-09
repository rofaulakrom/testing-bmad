<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manajemen Layanan') }}
            </h2>
            <a href="{{ route('admin.services.create') }}" class="bg-primary text-white px-4 py-2 rounded-md text-sm hover:bg-orange-600 transition">
                Tambah Layanan
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($services->isEmpty())
                        <p class="text-gray-500 text-center py-4">Belum ada layanan yang ditambahkan.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b dark:border-gray-700 text-sm uppercase text-gray-500 bg-gray-50 dark:bg-gray-900">
                                        <th class="p-3">Nama Layanan</th>
                                        <th class="p-3">Slug</th>
                                        <th class="p-3">Dibuat</th>
                                        <th class="p-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $service)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750">
                                        <td class="p-3 font-semibold">{{ $service->name }}</td>
                                        <td class="p-3 text-sm">{{ $service->slug }}</td>
                                        <td class="p-3 text-sm">{{ $service->created_at->format('d M Y') }}</td>
                                        <td class="p-3 text-right space-x-2">
                                            <a href="{{ route('admin.services.edit', $service) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus layanan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                            </form>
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

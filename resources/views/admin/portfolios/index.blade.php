<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Manajemen Portofolio') }}
            </h2>
            <a href="{{ route('admin.portfolios.create') }}" class="bg-primary text-white px-4 py-2 rounded-md text-sm hover:bg-orange-600 transition">
                Tambah Portofolio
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
                    @if($portfolios->isEmpty())
                        <p class="text-gray-500 text-center py-4">Belum ada portofolio yang ditambahkan.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b dark:border-gray-700 text-sm uppercase text-gray-500 bg-gray-50 dark:bg-gray-900">
                                        <th class="p-3">Gambar</th>
                                        <th class="p-3">Judul Proyek</th>
                                        <th class="p-3">Klien & Tahun</th>
                                        <th class="p-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($portfolios as $portfolio)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750">
                                        <td class="p-3">
                                            @if($portfolio->image_path)
                                                <img src="{{ Storage::url($portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="w-16 h-16 object-cover rounded">
                                            @else
                                                <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center text-xs text-gray-400">No Img</div>
                                            @endif
                                        </td>
                                        <td class="p-3 font-semibold">{{ $portfolio->title }}</td>
                                        <td class="p-3 text-sm">{{ $portfolio->client_name }} <br><span class="text-xs text-gray-500">{{ $portfolio->year }}</span></td>
                                        <td class="p-3 text-right space-x-2">
                                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                                            <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus portofolio ini?');">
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

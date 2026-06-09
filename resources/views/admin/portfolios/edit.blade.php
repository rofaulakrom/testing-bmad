<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Portofolio: ') }} {{ $portfolio->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Judul Proyek</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $portfolio->title) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-brand focus:ring-brand" required>
                            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="client_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Klien</label>
                                <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $portfolio->client_name) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-brand focus:ring-brand" required>
                                @error('client_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tahun Penyelesaian</label>
                                <input type="number" name="year" id="year" value="{{ old('year', $portfolio->year) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-brand focus:ring-brand" required>
                                @error('year') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi/Studi Kasus</label>
                            <textarea name="description" id="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-brand focus:ring-brand" required>{{ old('description', $portfolio->description) }}</textarea>
                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Saat Ini</label>
                            @if($portfolio->image_path)
                                <div class="mt-2 mb-3">
                                    <img src="{{ Storage::url($portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="h-32 object-contain rounded border dark:border-gray-700">
                                </div>
                            @else
                                <p class="text-sm text-gray-500 mt-2 mb-3">Belum ada gambar</p>
                            @endif

                            <label for="image_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Unggah Gambar Baru (Opsional)</label>
                            <input type="file" name="image_path" id="image_path" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-orange-600 dark:file:bg-gray-700 dark:hover:file:bg-gray-600" accept="image/*">
                            <p class="text-xs text-gray-500 mt-1">Mengunggah gambar baru akan menimpa gambar lama. Maksimal 2MB.</p>
                            @error('image_path') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('admin.portfolios.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-orange-600 transition">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

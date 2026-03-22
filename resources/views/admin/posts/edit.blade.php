<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Berita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="{{ route('posts.update', $post) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="judul" :value="__('Judul Berita')" />
                            <x-text-input id="judul" class="block mt-1 w-full" type="text" name="judul" :value="old('judul', $post->judul)" required />
                            <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="kategori" :value="__('Kategori')" />
                            <select id="kategori" name="kategori" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="Pengumuman" {{ $post->kategori == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                <option value="Kegiatan" {{ $post->kategori == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                                <option value="Layanan" {{ $post->kategori == 'Layanan' ? 'selected' : '' }}>Layanan</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="konten" :value="__('Isi Konten')" />
                            <textarea id="konten" name="konten" rows="10" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('konten', $post->konten) }}</textarea>
                            <x-input-error :messages="$errors->get('konten')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-8">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_global" value="1" {{ $post->is_global ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Tampilkan secara Global') }}</span>
                            </label>

                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_headline" value="1" {{ $post->is_headline ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Jadikan Headline') }}</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-4 gap-4">
                            <a href="{{ route('posts.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Batal</a>
                            <x-primary-button class="bg-[var(--primary-color)]">
                                {{ __('Perbarui Berita') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

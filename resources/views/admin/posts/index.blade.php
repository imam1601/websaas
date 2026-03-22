<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Berita') }}
            </h2>
            <a href="{{ route('posts.create') }}" class="bg-[var(--primary-color)] text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:opacity-90 transition">
                + Tambah Berita
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-600 uppercase font-bold text-[10px] tracking-widest border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-4">Judul</th>
                                    <th class="px-6 py-4">Kategori</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($posts as $post)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-800">{{ $post->judul }}</div>
                                            <div class="text-[10px] text-gray-400 mt-1 uppercase">{{ $post->created_at->translatedFormat('d F Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded-md text-[10px] font-bold uppercase">{{ $post->kategori }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex gap-1">
                                                @if($post->is_global)
                                                    <span class="bg-red-50 text-red-600 px-2 py-1 rounded-md text-[10px] font-bold uppercase">Global</span>
                                                @endif
                                                @if($post->is_headline)
                                                    <span class="bg-yellow-50 text-yellow-600 px-2 py-1 rounded-md text-[10px] font-bold uppercase">Headline</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('posts.edit', $post) }}" class="text-blue-500 hover:text-blue-700 font-bold">Edit</a>
                                                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Menu Navigasi') }}
            </h2>
            <a href="{{ route('menus.create') }}" class="bg-[var(--primary-color)] text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:opacity-90 transition">
                + Tambah Menu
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
                                    <th class="px-6 py-4">Label</th>
                                    <th class="px-6 py-4">URL</th>
                                    <th class="px-6 py-4">Urutan</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse ($menus as $menu)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-800">{{ $menu->label }}</div>
                                            @if($menu->children->count() > 0)
                                                <div class="text-[10px] text-blue-500 mt-1 uppercase">{{ $menu->children->count() }} Submenu</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $menu->url }}</td>
                                        <td class="px-6 py-4">{{ $menu->urutan }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('menus.edit', $menu) }}" class="text-blue-500 hover:text-blue-700 font-bold">Edit</a>
                                                <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada menu navigasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

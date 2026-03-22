@extends('layouts.app', ['title' => $post->judul])

@section('content')
<article class="py-12 bg-white">
    <div class="container mx-auto max-w-4xl px-4">
        <header class="mb-10 text-center">
            <div class="flex justify-center gap-2 mb-4">
                <span class="bg-[var(--primary-color)] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">{{ $post->kategori ?? 'Berita' }}</span>
                @if($post->is_global)
                    <span class="bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">Pusat</span>
                @endif
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-6 uppercase">{{ $post->judul }}</h1>
            <div class="flex items-center justify-center gap-4 text-gray-500 text-sm">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Admin {{ $opd->nama_opd }}
                </div>
                <span>•</span>
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    {{ $post->created_at->translatedFormat('d F Y') }}
                </div>
            </div>
        </header>

        <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
            <img src="{{ $post->thumbnail ? asset('storage/'.$post->thumbnail) : 'https://images.unsplash.com/photo-1504711432819-51c1b18d7bc7?auto=format&fit=crop&q=80&w=1200' }}" class="w-full h-auto">
        </div>

        <div class="prose prose-lg max-w-none prose-headings:text-[var(--primary-color)] prose-a:text-[var(--primary-color)] prose-img:rounded-2xl">
            {!! $post->konten !!}
        </div>

        <div class="mt-12 pt-8 border-t border-gray-100 flex justify-between items-center">
            <div class="flex gap-4">
                <span class="font-bold text-gray-400">BAGIKAN:</span>
                <!-- Social share buttons -->
            </div>
            <a href="{{ route('opd.index') }}" class="text-[var(--primary-color)] font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</article>
@endsection

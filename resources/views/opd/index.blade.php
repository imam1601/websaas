@extends('layouts.app', ['title' => $opd->nama_opd])

@section('content')
<!-- Hero Section -->
<section class="relative h-[400px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-[var(--primary-color)]/90 to-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4 text-center md:text-left">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 uppercase tracking-tight">{{ $opd->nama_opd }}</h1>
            <p class="text-lg text-white/90 mb-8 leading-relaxed">{{ $opd->alamat ?? 'Melayani dengan hati untuk kemajuan daerah.' }}</p>
            <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                <a href="#layanan" class="bg-yellow-400 text-gray-900 px-8 py-3 rounded-full font-bold shadow-lg hover:bg-yellow-300 transition-colors">Layanan Publik</a>
                <a href="#berita" class="bg-white/10 backdrop-blur text-white border border-white/30 px-8 py-3 rounded-full font-bold hover:bg-white/20 transition-colors">Telusuri Berita</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats/Features -->
<div class="container mx-auto px-4 -mt-12 relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-yellow-400">
            <div class="text-[var(--primary-color)] mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
            <h3 class="font-bold text-lg mb-2">Profil Instansi</h3>
            <p class="text-gray-500 text-sm">Mengenal lebih dekat struktur dan tugas pokok fungsi kami.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-blue-400">
            <div class="text-[var(--primary-color)] mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h3 class="font-bold text-lg mb-2">Berita Terbaru</h3>
            <p class="text-gray-500 text-sm">Update informasi kegiatan dan pengumuman terhangat.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-green-400">
            <div class="text-[var(--primary-color)] mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
            </div>
            <h3 class="font-bold text-lg mb-2">Layanan Pengaduan</h3>
            <p class="text-gray-500 text-sm">Sampaikan aspirasi dan kendala Anda kepada kami.</p>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<section id="berita" class="py-20 container mx-auto px-4">
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-3xl font-bold border-l-4 border-[var(--primary-color)] pl-4">Warta SKPD</h2>
        <a href="#" class="text-[var(--primary-color)] font-semibold hover:underline">Lihat Semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($posts as $post)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                <img src="{{ $post->thumbnail ? asset('storage/'.$post->thumbnail) : 'https://images.unsplash.com/photo-1504711432819-51c1b18d7bc7?auto=format&fit=crop&q=80&w=800' }}" class="h-48 w-full object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-[10px] font-bold bg-blue-50 text-blue-600 px-2 py-0.5 rounded uppercase">{{ $post->kategori ?? 'Berita' }}</span>
                        @if($post->is_global)
                            <span class="text-[10px] font-bold bg-red-50 text-red-600 px-2 py-0.5 rounded uppercase">Nasional</span>
                        @endif
                    </div>
                    <h4 class="font-bold text-lg text-gray-800 leading-tight mb-3 hover:text-[var(--primary-color)]">
                        <a href="{{ route('opd.post.show', $post->slug) }}">{{ $post->judul }}</a>
                    </h4>
                    <p class="text-gray-600 mb-6 line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags($post->konten), 120) }}</p>
                    <div class="text-xs text-gray-400 italic">
                        {{ $post->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection

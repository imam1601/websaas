
@extends('layouts.app', ['title' => 'Portal Berita Terintegrasi'])

@section('content')
<section class="bg-[var(--primary-color)] text-white py-20 px-4">
    <div class="container mx-auto text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 animate-fade-in">Portal Berita Terintegrasi</h1>
        <p class="text-xl opacity-90 max-w-2xl mx-auto mb-8">Informasi terkini dan terpercaya dari seluruh Satuan Kerja di Pemerintah Kabupaten.</p>
        <div class="flex justify-center gap-4">
            <a href="#berita" class="bg-white text-[var(--primary-color)] px-8 py-3 rounded-full font-bold shadow-xl hover:scale-105 transition-transform">Lihat Berita</a>
            <a href="#" class="border-2 border-white px-8 py-3 rounded-full font-bold hover:bg-white hover:text-[var(--primary-color)] transition-all">Daftar OPD</a>
        </div>
    </div>
</section>

<section id="berita" class="py-16 container mx-auto px-4">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Berita Terkini</h2>
            <div class="h-1.5 w-24 bg-[var(--primary-color)] rounded-full"></div>
        </div>
        <div class="flex gap-2">
            <button class="bg-gray-200 p-2 rounded-lg hover:bg-gray-300 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
            </button>
            <button class="bg-gray-200 p-2 rounded-lg hover:bg-gray-300 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($posts as $post)
            <article class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 flex flex-col group">
                <div class="relative overflow-hidden h-52">
                    <img src="{{ $post->thumbnail ? asset('storage/'.$post->thumbnail) : 'https://images.unsplash.com/photo-1585829365234-781f7cd717df?auto=format&fit=crop&q=80&w=800' }}" alt="{{ $post->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur text-[var(--primary-color)] text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $post->opd->nama_opd }}
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="text-xs text-gray-500 mb-3 flex items-center gap-2">
                        <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                        <span class="h-1 w-1 bg-gray-300 rounded-full"></span>
                        <span>{{ $post->kategori ?? 'Umum' }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4 line-clamp-2 hover:text-[var(--primary-color)] transition-colors">
                        <a href="{{ 'http://' . $post->opd->subdomain . '.majalengkakab.test/berita/' . $post->slug }}">
                            {{ $post->judul }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm line-clamp-3 mb-6 flex-grow">
                        {{ \Illuminate\Support\Str::limit(strip_tags($post->konten), 120) }}
                    </p>
                    <a href="{{ 'http://' . $post->opd->subdomain . '.majalengkakab.test/berita/' . $post->slug }}" class="text-[var(--primary-color)] font-bold text-sm inline-flex items-center gap-2 group/btn">
                        Baca Selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="mb-4 flex justify-center text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 4v4h4" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-6 4h3" /></svg>
                </div>
                <p class="text-xl text-gray-400 font-medium">Belum ada berita yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $posts->links() }}
    </div>
</section>
@endsection

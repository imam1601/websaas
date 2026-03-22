@extends('layouts.app', ['title' => $page->judul])

@section('content')
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="h-48 bg-[var(--primary-color)] flex items-center px-12">
                <h1 class="text-3xl md:text-5xl font-bold text-white uppercase">{{ $page->judul }}</h1>
            </div>
            
            <div class="p-8 md:p-12 lg:p-16">
                <div class="prose prose-lg max-w-none prose-headings:text-[var(--primary-color)] prose-img:rounded-2xl">
                    {!! $page->konten !!}
                </div>
            </div>
        </div>
        
        <div class="mt-8 text-center">
            <a href="{{ route('opd.index') }}" class="inline-flex items-center gap-2 text-[var(--primary-color)] font-bold hover:underline">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection

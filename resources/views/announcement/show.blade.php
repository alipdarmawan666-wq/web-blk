{{-- Menggunakan layout utama --}}
@extends('layouts.app-v2') 

{{-- Mendefinisikan judul halaman --}}
@section('title', $announcement->judul)

@section('content')
<section class="py-12 md:py-24">
    <div class="max-w-4xl mx-auto px-4">
        
        <article class="bg-white shadow-lg rounded-lg overflow-hidden">
            @if ($announcement->gambar_url)
                <img src="{{ $announcement->gambar_url }}" alt="Gambar Pengumuman" class="w-full h-auto max-h-96 object-cover object-center">
            @endif
            <div class="p-6 md:p-8">
                <header class="mb-4">
                    {{-- Judul Pengumuman --}}
                    <h1 class="text-3xl md:text-4xl font-bold text-dark tracking-tight">
                        {{ $announcement->judul }}
                    </h1>
                    {{-- Tanggal Publikasi --}}
                    <p class="text-sm text-gray-500 mt-2">
                        {{ \Carbon\Carbon::parse($announcement->tanggal_publikasi)->translatedFormat('l, d F Y H:i') }}
                    </p>
                </header>
                
                {{-- Isi Pengumuman --}}
                <div class="prose prose-blue max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($announcement->isi)) !!}
                </div>

                @if ($announcement->file_lampiran_url)
                    <div class="mt-6 border-t pt-4">
                        <a href="{{ $announcement->file_lampiran_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Unduh Lampiran
                        </a>
                    </div>
                @endif

                <div class="mt-8 border-t pt-6">
                    <a href="{{ route('announcement.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Semua Pengumuman
                    </a>
                </div>
            </div>
        </article>

    </div>
</section>
@endsection

@push('styles')
{{-- Menambahkan sedikit CSS kustom jika diperlukan --}}
<style>
    .prose-blue a {
        color: #2563eb;
    }
    .prose-blue a:hover {
        color: #1d4ed8;
    }
</style>
@endpush

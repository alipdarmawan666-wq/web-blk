{{-- Menggunakan layout utama --}}
@extends('layouts.app-v2') 

{{-- Mendefinisikan judul halaman --}}
@section('title', 'Pengumuman Kategori: ' . $kategori)

@section('content')
<section class="py-12 md:py-24 bg-gray-100">
    <div class="max-w-4xl mx-auto px-4">

        {{-- Judul Halaman --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-dark tracking-tight">
                Kategori: {{ $kategori }}
            </h1>
            <p class="mt-3 text-lg text-gray-600 max-w-2xl mx-auto">
                Semua pengumuman dalam kategori ini.
            </p>
        </div>

        {{-- Kontainer untuk daftar Pengumuman --}}
        @if($announcements->isEmpty())
            <div class="text-center bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded-md shadow-md mb-8">
                <p class="font-bold text-xl">Belum Ada Pengumuman</p>
                <p class="mt-2">Saat ini belum ada pengumuman dalam kategori ini. Silakan periksa kembali nanti.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach ($announcements as $announcement)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col text-dark transform hover:-translate-y-1 transition-transform duration-300">
                        @if($announcement->gambar_url)
                            <img src="{{ $announcement->gambar_url }}" alt="{{ $announcement->judul }}" class="w-full h-40 object-cover">
                        @else
                            <img src="{{ asset('images/placeholder.jpg') }}" alt="Gambar Pengumuman" class="w-full h-40 object-cover">
                        @endif
                        
                        <div class="p-6 flex flex-col flex-grow">
                            <div>
                                <h3 class="font-bold text-xl mb-2 min-h-[56px]">
                                    {{ $announcement->judul }}
                                </h3>
                                <p class="text-sm text-gray-500 mb-4">
                                    {{ \Carbon\Carbon::parse($announcement->tanggal_publikasi)->translatedFormat('d F Y') }}
                                </p>
                                <p class="text-gray-600 text-sm mb-4">
                                    {{ Str::limit($announcement->isi, 70, '') }}
                                    @if(strlen($announcement->isi) > 70)
                                        <a href="{{ route('announcement.show', $announcement) }}" class="text-blue-600 hover:text-blue-800 font-semibold">...Lihat Selengkapnya</a>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            <div class="mt-8">
                {{ $announcements->links() }}
            </div>
        @endif
        
        <div class="mt-12 border-t pt-6 text-center">
            <a href="{{ route('announcement.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold inline-flex items-center">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Semua Pengumuman
            </a>
        </div>
    </div>
</section>
@endsection

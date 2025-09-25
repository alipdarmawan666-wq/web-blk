@extends('layouts.app-v2')

@section('content')
<div class="max-w-4xl mx-auto px-4 md:px-6 py-12 md:py-24">
    <h2 class="text-3xl font-bold tracking-tighter sm:text-4xl text-dark text-center">Pengumuman Terbaru</h2>
    <p class="mt-4 text-lg text-gray-600 text-center max-w-2xl mx-auto">Informasi terbaru seputar pelatihan dan kegiatan Balai Latihan Kerja.</p>

    <div class="mt-10">
        @if($orderedAnnouncements->isEmpty() || $orderedAnnouncements->flatten()->isEmpty())
            <div class="text-center bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded-md shadow-md mb-8">
                <p class="font-bold text-xl">Belum Ada Pengumuman</p>
                <p class="mt-2">Saat ini belum ada pengumuman yang dipublikasikan.</p>
            </div>
        @else
            @foreach ($orderedAnnouncements as $kategori => $announcementsInKategori)
                @if($announcementsInKategori->isNotEmpty())
                    <div class="flex justify-between items-center mt-8 mb-4 pb-2 border-b border-gray-200">
                        <h3 class="text-xl font-bold text-gray-800">{{ $kategori }}</h3>
                        <a href="{{ route('announcement.category', ['kategori' => $kategori]) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm flex items-center">
                            Lihat Lainnya
                            <svg class="ml-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                        @foreach ($announcementsInKategori->take(3) as $announcement)
                            <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col transform hover:scale-105 transition-all duration-200">
                                @if($announcement->gambar_url)
                                    <img src="{{ $announcement->gambar_url }}" alt="{{ $announcement->judul }}" class="w-full h-36 object-cover">
                                @else
                                    <img src="{{ asset('images/placeholder.jpg') }}" alt="Gambar Pengumuman" class="w-full h-36 object-cover">
                                @endif
                                <div class="p-4 flex flex-col flex-grow">
                                    <h4 class="font-semibold text-lg text-gray-900 mb-2 min-h-[48px]">
                                        {{ $announcement->judul }}
                                    </h4>
                                    <p class="text-sm text-gray-500 mb-3">
                                        {{ \Carbon\Carbon::parse($announcement->created_at)->translatedFormat('d F Y') }}
                                    </p>
                                    <p class="text-gray-700 text-sm flex-grow mb-3">
                                        {{ Str::limit($announcement->isi, 100, '') }}
                                    </p>
                                    <div class="mt-auto flex justify-between items-center">
                                        <a href="{{ route('announcement.show', $announcement) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            Baca Selengkapnya
                                        </a>
                                        @if($announcement->file_lampiran_url)
                                            <a href="{{ $announcement->file_lampiran_url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13.5"></path></svg>
                                                Lampiran
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
        @endif
    </div>
</div>
@endsection

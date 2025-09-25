@extends('layouts.participant')

@section('content')
<div class="bg-white shadow-md rounded-lg p-6">
    <a href="{{ route('participant.announcements') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold mb-4">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Daftar Pengumuman
    </a>

    <h1 class="text-3xl font-bold text-gray-900 mt-4">{{ $announcement->judul }}</h1>
    <p class="text-sm text-gray-500 mt-2 mb-4">
        Dipublikasikan pada: {{ \Carbon\Carbon::parse($announcement->created_at)->translatedFormat('d F Y') }}
    </p>

    @if($announcement->gambar_url)
        <img src="{{ $announcement->gambar_url }}" alt="{{ $announcement->judul }}" class="w-full h-auto object-cover rounded-lg my-4">
    @endif

    <div class="prose max-w-none mt-6">
        {!! $announcement->isi !!}
    </div>

    @if($announcement->file_lampiran_url)
        <div class="mt-6">
            <a href="{{ $announcement->file_lampiran_url }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Unduh Lampiran
            </a>
        </div>
    @endif
</div>
@endsection

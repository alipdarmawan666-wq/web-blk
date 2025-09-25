@extends('layouts.app-v2')

@section('title', 'Registrasi Ditolak')

@section('content')
<section class="py-12 md:py-24 bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="max-w-md mx-auto px-4">
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-8 rounded-lg shadow-lg text-center">
            <div class="flex justify-center mb-4">
                <svg class="h-16 w-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold mb-4">
                Registrasi Ditolak
            </h1>
            <p class="mt-3 text-lg mb-6">
                Maaf, usia Anda tidak memenuhi persyaratan untuk mendaftar. Usia yang diizinkan adalah 17-40 tahun.
            </p>
            <a href="{{ route('registration.create.step1') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Kembali ke Pendaftaran
            </a>
        </div>
    </div>
</section>
@endsection
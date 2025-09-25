@extends('layouts.app-v2')

@section('title', 'Pendaftaran Berhasil')

@section('content')
<main class="flex-grow">
    <section class="my-12 max-w-2xl mx-auto px-4">
        <div class="bg-white p-8 rounded-lg shadow-lg text-center">
            <div class="mb-4">
                <svg class="h-16 w-16 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h1 class="mt-4 text-3xl font-extrabold text-dark">Pendaftaran Berhasil!</h1>
                <p class="mt-4 text-gray-600">
                    Terima kasih, <strong>{{ $successData['full_name'] }}</strong>. Pendaftaran Anda telah kami terima. 
                    Silakan simpan NIK di bawah ini untuk melakukan pengecekan status kelulusan Anda di kemudian hari.
                </p>
                <div class="mt-6 bg-gray-100 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">NIK Anda</p>
                    <p class="text-2xl font-bold tracking-widest text-dark">{{ $successData['nik'] }}</p>
                </div>

                @if ($registration && $progress)
                    <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-xl font-semibold mb-4">Status Pendaftaran Anda</h3>

                            <div class="relative pt-1">
                                <div class="flex mb-2 items-center justify-between">
                                    <div>
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full {{ 
                                            ($registration->status == 'ditolak' || $registration->status == 'gagal' || $registration->status == 'tidak diketahui') ? 'text-red-600 bg-red-200' : 'text-blue-600 bg-blue-200'
                                        }}">
                                            {{ $progress['status_text'] }}
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        @if ($progress['current_step'] > 0)
                                            <span class="text-xs font-semibold inline-block text-blue-600">
                                                Langkah {{ $progress['current_step'] }} dari {{ count($progress['steps']) }}
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold inline-block text-red-600">
                                                Tidak dalam Progres
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center relative mt-4 mb-2">
                                    @foreach ($progress['steps'] as $stepNumber => $stepName)
                                        @php
                                            $circleClass = 'w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold z-10';
                                            $lineClass = 'flex-grow h-1 bg-gray-300';

                                            if ($stepNumber < $progress['current_step']) {
                                                $circleClass .= ' bg-blue-500';
                                            } elseif ($stepNumber == $progress['current_step'] && $progress['current_step'] > 0) {
                                                $circleClass .= ' bg-blue-500';
                                            } elseif ($registration->status == 'ditolak' && $stepNumber == 2) {
                                                $circleClass .= ' bg-red-500';
                                            } elseif ($registration->status == 'gagal' && $stepNumber == 3) {
                                                $circleClass .= ' bg-red-500';
                                            } else {
                                                $circleClass .= ' bg-gray-400';
                                            }

                                            // Line coloring logic
                                            if ($stepNumber < $progress['current_step']) {
                                                $lineClass = 'flex-grow h-1 bg-blue-500';
                                            } elseif (
                                                ($registration->status == 'ditolak' && $stepNumber == 2) || 
                                                ($registration->status == 'gagal' && $stepNumber == 3)
                                            ) {
                                                if ($stepNumber == 2 && $registration->status == 'ditolak') {
                                                     $lineClass = 'flex-grow h-1 bg-blue-500';
                                                } elseif ($stepNumber == 3 && $registration->status == 'gagal') {
                                                     $lineClass = 'flex-grow h-1 bg-blue-500';
                                                } else {
                                                    $lineClass = 'flex-grow h-1 bg-gray-300';
                                                }
                                            } else {
                                                $lineClass = 'flex-grow h-1 bg-gray-300';
                                            }

                                        @endphp
                                        <div class="flex flex-col items-center flex-1 z-10">
                                            <div class="{{ $circleClass }}">{{ $stepNumber }}</div>
                                            <div class="text-center mt-2 text-xs {{ 
                                                ($stepNumber <= $progress['current_step'] && $progress['current_step'] > 0 && 
                                                 !($registration->status == 'ditolak' && $stepNumber >= 2) && 
                                                 !($registration->status == 'gagal' && $stepNumber >= 3)
                                                ) ? 'text-blue-600 font-semibold' : (
                                                ($registration->status == 'ditolak' && $stepNumber == 2) || 
                                                ($registration->status == 'gagal' && $stepNumber == 3) ? 'text-red-600 font-semibold' : 'text-gray-500'
                                                )
                                            }}">
                                                {{ $stepName }}
                                            </div>
                                        </div>
                                        @if (!$loop->last)
                                            <div class="{{ $lineClass }} -ml-4 -mr-4"></div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            @if ($progress['current_step'] == 0)
                                <p class="mt-4 text-red-600">Status pendaftaran Anda: {{ $progress['status_text'] }}. Silakan hubungi admin untuk informasi lebih lanjut.</p>
                            @elseif ($progress['current_step'] == 1)
                                <p class="mt-4 text-gray-700">Pendaftaran Anda telah berhasil diselesaikan. Silakan tunggu verifikasi dari admin.</p>
                            @elseif ($progress['current_step'] == 2)
                                <p class="mt-4 text-gray-700">Pendaftaran Anda sedang menunggu verifikasi dari admin.</p>
                            @elseif ($progress['current_step'] == 3)
                                <p class="mt-4 text-gray-700">Pendaftaran Anda telah disetujui, dan sedang dalam proses seleksi.</p>
                            @elseif ($progress['current_step'] == 4)
                                <p class="mt-4 text-green-600">Selamat! Anda telah lulus seleksi dan dapat melanjutkan ke tahap pelatihan.</p>
                                {{-- START: Added section for login information --}}
                                @if ($registration->status === 'diterima' && $registration->participant && $registration->participant->email)
                                    <div class="mt-6 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg text-left">
                                        <p class="font-bold mb-2">Informasi Login Anda:</p>
                                        <p class="mb-2">Anda dapat login ke dashboard peserta dengan informasi berikut:</p>
                                        <p><strong>Username (Email):</strong> {{ $registration->participant->email }}</p>
                                        <p><strong>Password Awal:</strong> {{ $registration->participant->nik ?? '[NIK Anda]' }}</p>
                                        <p class="text-sm italic mt-2">Disarankan untuk segera mengganti password Anda setelah login pertama kali.</p>
                                        <div class="mt-4 text-center">
                                            <a href="{{ route('login') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                                                Login ke Dashboard
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                {{-- END: Added section for login information --}}
                            @endif
                        </div>
                    </div>
                @else
                    <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <p>Data pendaftaran tidak ditemukan untuk menampilkan progres.</p>
                        </div>
                    </div>
                @endif

                <div class="mt-8">
                    <a href="{{ route('home') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition-transform transform hover:scale-105">
                        Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

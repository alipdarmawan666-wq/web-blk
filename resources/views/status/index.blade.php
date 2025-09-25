@extends('layouts.app-v2')

@php
// Define status details similar to the React component for easier management
$statusDetails = [
    'menunggu' => [
        'title' => 'Data Diterima',
        'description' => 'Pendaftaran Anda telah kami terima dan sedang menunggu verifikasi oleh tim administrasi kami. Status ini berarti data Anda belum diverifikasi oleh admin.',
        'icon' => '<svg class="h-12 w-12 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'cardClass' => 'border-blue-500',
    ],
    'disetujui' => [
        'title' => 'Dokumen Terverifikasi & Jadwal Tes',
        'description' => 'Selamat, dokumen Anda telah berhasil diverifikasi oleh admin. Anda akan segera dihubungi untuk informasi jadwal tes seleksi.',
        'icon' => '<svg class="h-12 w-12 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'cardClass' => 'border-yellow-500',
    ],
    'diterima' => [
        'title' => 'Lulus Seleksi & Mulai Pelatihan',
        'description' => 'Selamat! Anda dinyatakan lulus tes seleksi. Anda akan segera menerima informasi mengenai tanggal mulai pelatihan.',
        'icon' => '<svg class="h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'cardClass' => 'border-green-500',
    ],
    'ditolak' => [
        'title' => 'Pendaftaran Ditolak',
        'description' => 'Mohon maaf, pendaftaran Anda telah ditolak oleh admin setelah proses verifikasi awal.',
        'icon' => '<svg class="h-12 w-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'cardClass' => 'border-red-500',
    ],
    'gagal' => [
        'title' => 'Gagal Seleksi',
        'description' => 'Mohon maaf, Anda dinyatakan gagal dalam proses tes seleksi. Anda dapat mencoba lagi pada periode pendaftaran berikutnya.',
        'icon' => '<svg class="h-12 w-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'cardClass' => 'border-red-500',
    ],
    'tidak diketahui' => [
        'title' => 'Status Tidak Diketahui',
        'description' => 'Status pendaftaran Anda tidak diketahui atau data tidak ditemukan. Silakan hubungi administrasi untuk bantuan lebih lanjut.',
        'icon' => '<svg class="h-12 w-12 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.79 4 4s-1.79 4-4 4-4-1.79-4-4a4.008 4.008 0 011.036-2.472z" /><path d="M12 12V9.5" /></svg>',
        'cardClass' => 'border-gray-500',
    ],
    'default' => [
        'title' => 'Status Tidak Ditemukan',
        'description' => 'Data pendaftaran Anda tidak dapat ditemukan. Pastikan Anda memasukkan NIK yang benar atau silakan hubungi administrasi.',
        'icon' => '<svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>',
        'cardClass' => 'border-gray-400',
    ]
];
@endphp

@section('content')
<div class="container mx-auto max-w-2xl py-12">
    <div class="bg-white p-8 rounded-lg shadow-lg">
        <div class="text-center">
            <h1 class="text-3xl font-extrabold text-dark">Cek Status Pendaftaran</h1>
            <p class="mt-2 text-gray-600">Masukkan NIK Anda untuk melihat status pendaftaran.</p>
        </div>

        <form action="{{ route('status.check') }}" method="POST" class="mt-8 flex items-start gap-4">
            @csrf
            <div class="flex-grow">
                <label for="nik" class="sr-only">NIK</label>
                <input type="text" name="nik" id="nik"
                       class="shadow appearance-none border rounded w-full py-3 px-4 text-dark leading-tight focus:outline-none focus:shadow-outline @error('nik') border-red-500 @enderror"
                       placeholder="Masukkan 16 digit NIK Anda" value="{{ old('nik') }}" required>
                @error('nik')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition-transform transform hover:scale-105 inline-flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                Cek
            </button>
        </form>
    </div>

    <div class="mt-8">
        @if(isset($result))
            @php
                $latestRegistration = $result->registrations->sortByDesc('registration_date')->first();
                $status = $latestRegistration ? $latestRegistration->status : 'default';
                $details = $statusDetails[$status] ?? $statusDetails['default'];
            @endphp
            <div class="border-2 {{ $details['cardClass'] }} bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="mx-auto w-fit">
                    {!! $details['icon'] !!}
                </div>
                <h2 class="font-bold mt-4 text-2xl text-dark">{{ $details['title'] }}</h2>
                <p class="mt-2 text-gray-600">{{ $details['description'] }}</p>

                <div class="mt-6 bg-gray-50 p-4 rounded-lg text-left text-sm space-y-2">
                    <p><strong>NIK:</strong> {{ $result->nik }}</p>
                    <p><strong>Nama Lengkap:</strong> {{ $result->full_name ?? 'N/A' }}</p>
                    <p><strong>Program Pelatihan:</strong> {{ $latestRegistration->program->title ?? 'N/A' }}</p>
                    <p><strong>Status Pendaftaran:</strong> {{ ucfirst($status) }}</p>
                </div>

                @if ($registration && $progress)
                    <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-xl font-semibold mb-4">Progress Pendaftaran</h3>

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
                                {{-- START: Login information for accepted participants --}}
                                @if ($status === 'diterima' && $result->email)
                                    <div class="mt-6 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg text-left">
                                        <p class="font-bold mb-2">Informasi Login Anda:</p>
                                        <p class="mb-2">Anda dapat login ke dashboard peserta dengan informasi berikut:</p>
                                        <p><strong>Username (Email):</strong> {{ $result->email }}</p>
                                        <p><strong>Password Awal:</strong> {{ $result->nik }}</p>
                                        <p class="text-sm italic mt-2">Disarankan untuk segera mengganti password Anda setelah login pertama kali.</p>
                                        <div class="mt-4 text-center">
                                            <a href="{{ route('login') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                                                Login ke Dashboard
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                {{-- END: Login information for accepted participants --}}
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
                
                {{-- This is the old login info block. I'm removing it from here as it's now inside the step 4 condition --}}
                
            </div>
        @elseif(session('not_found'))
             <div class="border-2 border-dashed bg-white p-8 rounded-lg shadow-lg text-center">
                 <div class="mx-auto w-fit">
                    <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                 </div>
                 <h2 class="font-bold mt-4 text-2xl text-dark">Data Tidak Ditemukan</h2>
                 <p class="mt-2 text-gray-600">NIK yang Anda masukkan tidak dapat ditemukan. Pastikan Anda memasukkan NIK yang benar.</p>
             </div>
        @endif
    </div>
</div>
@endsection

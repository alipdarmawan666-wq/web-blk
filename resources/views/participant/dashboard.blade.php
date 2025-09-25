@extends('layouts.participant')

@section('content')
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Peserta</h2>
    <p class="mt-2 text-gray-600">Selamat datang di dashboard peserta.</p>

    @if ($registration && $registration->program)
        <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-semibold mb-4 text-gray-800">Informasi Program Pelatihan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <h4 class="font-semibold text-gray-600">Program yang Dipilih</h4>
                        <p class="text-gray-900">{{ $registration->program->title }}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-600">Tanggal Mulai</h4>
                        <p class="text-gray-900">{{ \Carbon\Carbon::parse($registration->program->start_date)->isoFormat('D MMMM YYYY') }}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-600">Tempat Pelatihan</h4>
                        <p class="text-gray-900">Balai Latihan Kerja Bogo</p>
                    </div>
                </div>

                @php
                    $startDate = \Carbon\Carbon::parse($registration->program->start_date)->startOfDay();
                    $endDate = \Carbon\Carbon::parse($registration->program->end_date)->endOfDay();
                    $today = \Carbon\Carbon::now();
                    
                    $progressPercentage = 0;
                    if ($registration->status === 'diterima') {
                        if ($today->isAfter($endDate)) {
                            $progressPercentage = 100;
                        } elseif ($today->isBetween($startDate, $endDate)) {
                            $totalDuration = $startDate->diffInSeconds($endDate);
                            if ($totalDuration > 0) {
                                $elapsedDuration = $startDate->diffInSeconds($today);
                                $progressPercentage = round(($elapsedDuration / $totalDuration) * 100);
                            } else {
                                $progressPercentage = 100;
                            }
                        }
                    }
                @endphp

                @if($registration->status === 'diterima')
                <div class="mt-6">
                    <div class="flex justify-between mb-1">
                        <span class="text-base font-medium text-blue-700">Progres Pelatihan</span>
                        <span class="text-sm font-medium text-blue-700">{{ $progressPercentage }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $progressPercentage }}%"></div>
                    </div>
                    @if($progressPercentage >= 100)
                        <p class="text-sm text-gray-500 mt-1 text-right">Pelatihan telah selesai.</p>
                    @elseif($today->isBefore($startDate))
                        <p class="text-sm text-gray-500 mt-1 text-right">Pelatihan akan segera dimulai.</p>
                    @endif
                </div>
                @endif
            </div>
        </div>
    @endif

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
                                    // If rejected/failed, fill line up to the previous step or if it's the specific failed step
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
                @endif
            </div>
        </div>
    @else
        <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <p>Anda belum memiliki pendaftaran aktif. Silakan daftar untuk program baru.</p>
            </div>
        </div>
    @endif
@endsection

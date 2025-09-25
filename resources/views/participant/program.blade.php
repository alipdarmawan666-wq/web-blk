@extends('layouts.participant')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Program Pelatihan Anda</h2>
        <p class="text-gray-600 mb-8">Berikut adalah daftar program pelatihan yang sedang atau telah Anda ikuti.</p>

        @if ($registrations->isEmpty())
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow-md" role="alert">
                <p class="font-bold">Informasi</p>
                <p>Anda saat ini tidak terdaftar dalam program pelatihan apa pun.</p>
            </div>
        @else
            <div class="space-y-8">
                @foreach ($registrations as $registration)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col md:flex-row">
                        <div class="md:w-1/3">
                            <img src="{{ $registration->program->image_url ?? asset('images/default-program.jpg') }}" alt="{{ $registration->program->title }}" class="object-cover w-full h-full">
                        </div>
                        <div class="p-6 md:w-2/3">
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $registration->program->title }}</h3>
                            <p class="text-gray-600 mb-4">
                                {{ $registration->program->description }}
                            </p>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
                                <div>
                                    <span class="font-semibold">Penyelenggara:</span>
                                    <p>{{ $registration->program->organizer->name ?? 'Tidak diketahui' }}</p>
                                </div>
                                <div>
                                    <span class="font-semibold">Instruktur:</span>
                                    <ul class="list-disc list-inside">
                                        @forelse ($registration->program->instructors as $instructor)
                                            <li>{{ $instructor->name }}</li>
                                        @empty
                                            <li>Belum ada instruktur</li>
                                        @endforelse
                                    </ul>
                                </div>
                                <div>
                                    <span class="font-semibold">Tanggal Mulai:</span>
                                    <p>{{ \Carbon\Carbon::parse($registration->program->start_date)->isoFormat('D MMMM YYYY') }}</p>
                                </div>
                                <div>
                                    <span class="font-semibold">Tanggal Selesai:</span>
                                    <p>{{ \Carbon\Carbon::parse($registration->program->end_date)->isoFormat('D MMMM YYYY') }}</p>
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

                            <div class="mt-6">
                                <span class="px-4 py-2 text-sm font-bold rounded-full
                                    @switch($registration->status)
                                        @case('menunggu')
                                            bg-yellow-200 text-yellow-800
                                            @break
                                        @case('disetujui')
                                            bg-blue-200 text-blue-800
                                            @break
                                        @case('diterima')
                                            bg-green-200 text-green-800
                                            @break
                                        @case('ditolak')
                                        @case('gagal')
                                            bg-red-200 text-red-800
                                            @break
                                        @default
                                            bg-gray-200 text-gray-800
                                    @endswitch">
                                    Status Pendaftaran: {{ ucfirst($registration->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

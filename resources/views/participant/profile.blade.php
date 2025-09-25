@extends('layouts.participant')

@section('content')
    <h2 class="text-2xl font-bold text-gray-800">Profil Peserta</h2>
    <p class="mt-2 text-gray-600">Lihat dan kelola informasi akun dan data pribadi Anda.</p>

    <!-- Account Information Card -->
    <div class="mt-6 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">Informasi Akun</h3>
                <a href="{{ route('participant.profile.edit-account') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Edit
                </a>
            </div>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600">Nama:</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email:</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $user->email }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-lg font-medium text-gray-900">Password</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Anda dapat mengubah password Anda kapan saja untuk keamanan akun.
                </p>
                <div class="mt-4">
                    <a href="{{ route('participant.profile.edit-password') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Ubah Password
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Data Card -->
    <div class="mt-6 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">Data Pribadi</h3>
                <a href="{{ route('participant.profile.edit-personal-data') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Edit
                </a>
            </div>
            @if ($participant)
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">NIK:</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $participant->nik }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Nama Lengkap:</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $participant->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Lahir:</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $participant->date_of_birth }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Alamat:</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $participant->address }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Nomor Telepon:</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $participant->phone_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pendidikan Terakhir:</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $participant->last_education }}</p>
                    </div>
                </div>
            @else
                <p class="text-gray-600">Data pribadi belum tersedia. Silakan lengkapi data Anda.</p>
            @endif
        </div>
    </div>
@endsection

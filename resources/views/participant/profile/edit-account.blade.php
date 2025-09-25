@extends('layouts.participant')

@section('content')
    <h2 class="text-2xl font-bold text-gray-800">Edit Informasi Akun</h2>
    <p class="mt-2 text-gray-600">Perbarui informasi profil akun dan alamat email Anda.</p>

    <div class="mt-6 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>
@endsection

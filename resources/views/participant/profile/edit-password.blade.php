@extends('layouts.participant')

@section('content')
    <h2 class="text-2xl font-bold text-gray-800">Ubah Password</h2>
    <p class="mt-2 text-gray-600">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>

    <div class="mt-6 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>
@endsection

@extends('layouts.participant')

@section('content')
    <h2 class="text-2xl font-bold text-gray-800">Edit Data Pribadi</h2>
    <p class="mt-2 text-gray-600">Perbarui informasi data pribadi Anda.</p>

    <div class="mt-6 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w-xl">
            <form method="post" action="{{ route('participant.profile.updatePersonalData') }}" class="mt-6 space-y-6">
                @csrf
                @method('patch')

                <div>
                    <x-input-label for="full_name" :value="__('Nama Lengkap')" />
                    <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $participant->full_name ?? '')" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('full_name')" />
                </div>

                <div>
                    <x-input-label for="date_of_birth" :value="__('Tanggal Lahir')" />
                    <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', $participant->date_of_birth ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
                </div>

                <div>
                    <x-input-label for="address" :value="__('Alamat')" />
                    <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $participant->address ?? '')" required autocomplete="street-address" />
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <div>
                    <x-input-label for="phone_number" :value="__('Nomor Telepon')" />
                    <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full" :value="old('phone_number', $participant->phone_number ?? '')" required autocomplete="tel" />
                    <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
                </div>

                <div>
                    <x-input-label for="last_education" :value="__('Pendidikan Terakhir')" />
                    <x-text-input id="last_education" name="last_education" type="text" class="mt-1 block w-full" :value="old('last_education', $participant->last_education ?? '')" required />
                    <x-input-error class="mt-2" :messages="$errors->get('last_education')" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>{{ __('Simpan') }}</x-primary-button>

                    @if (session('status') === 'profile-updated')
                        <p
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 2000)"
                            class="text-sm text-gray-600"
                        >{{ __('Disimpan.') }}</p>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection

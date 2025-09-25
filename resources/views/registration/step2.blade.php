@extends('layouts.app-v2')

@section('content')
<main class="flex-grow">
    <section class="my-12 max-w-2xl mx-auto px-4">
        <div class="bg-white p-8 rounded-lg shadow-lg">
            <h1 class="text-3xl font-extrabold text-center mb-2 text-dark">Langkah 2: Info Tambahan</h1>
            <p class="text-center text-gray-600 mb-8">Lengkapi informasi alamat dan kontak Anda.</p>

             @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            
            <form action="{{ route('registration.store.step2') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="date_of_birth" class="block text-dark text-sm font-bold mb-2">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $data['date_of_birth'] ?? '') }}"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-dark leading-tight focus:outline-none focus:shadow-outline @error('date_of_birth') border-red-500 @enderror" required>
                    @error('date_of_birth')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-dark text-sm font-bold mb-2">Jenis Kelamin</label>
                    <div class="mt-2">
                        <label class="inline-flex items-center mr-6">
                            <input type="radio" class="form-radio text-blue-600" name="gender" value="Laki-laki" {{ (old('gender', $data['gender'] ?? '') == 'Laki-laki') ? 'checked' : '' }} required>
                            <span class="ml-2 text-dark">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" class="form-radio text-blue-600" name="gender" value="Perempuan" {{ (old('gender', $data['gender'] ?? '') == 'Perempuan') ? 'checked' : '' }} required>
                            <span class="ml-2 text-dark">Perempuan</span>
                        </label>
                    </div>
                    @error('gender')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="province" class="block text-dark text-sm font-bold mb-2">Provinsi</label>
                    <input type="text" name="province" id="province" value="{{ $data['province'] ?? 'Jawa Timur' }}" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100" disabled>
                </div>

                <div>
                    <label for="kabupaten_kota" class="block text-dark text-sm font-bold mb-2">Kabupaten/Kota</label>
                    <input type="text" name="kabupaten_kota" id="kabupaten_kota" value="{{ $data['kabupaten_kota'] ?? '' }}" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100" disabled>
                </div>

                <div>
                    <label for="kecamatan" class="block text-dark text-sm font-bold mb-2">Kecamatan</label>
                    <input type="text" name="kecamatan" id="kecamatan" value="{{ $data['kecamatan'] ?? '' }}" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100" disabled>
                </div>

                <div>
                    <label for="desa" class="block text-dark text-sm font-bold mb-2">Desa</label>
                    <input type="text" name="desa" id="desa" value="{{ old('desa', $data['desa'] ?? '') }}"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-dark leading-tight focus:outline-none focus:shadow-outline @error('desa') border-red-500 @enderror"
                           placeholder="Nama Desa/Kelurahan" required>
                    @error('desa')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="jalan" class="block text-dark text-sm font-bold mb-2">Nama Jalan & Nomor Rumah</label>
                    <input type="text" name="jalan" id="jalan" value="{{ old('jalan', $data['jalan'] ?? '') }}"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-dark leading-tight focus:outline-none focus:shadow-outline @error('jalan') border-red-500 @enderror"
                           placeholder="Contoh: Jl. Merdeka No. 10" required>
                    @error('jalan')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="phone_number" class="block text-dark text-sm font-bold mb-2">Nomor Telepon/WA</label>
                    <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number', $data['phone_number'] ?? '') }}"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-dark leading-tight focus:outline-none focus:shadow-outline @error('phone_number') border-red-500 @enderror"
                           placeholder="08xxxxxxxxxx" required>
                    @error('phone_number')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="last_education" class="block text-dark text-sm font-bold mb-2">Pendidikan Terakhir</label>
                    <select name="last_education" id="last_education"
                            class="shadow appearance-none border rounded w-full py-3 px-4 text-dark leading-tight focus:outline-none focus:shadow-outline @error('last_education') border-red-500 @enderror" required>
                        <option value="" disabled {{ !isset($data['last_education']) ? 'selected' : '' }}>-- Pilih Pendidikan --</option>
                        <option value="SMP/Sederajat" {{ (old('last_education', $data['last_education'] ?? '') == 'SMP/Sederajat') ? 'selected' : '' }}>SMP/Sederajat</option>
                        <option value="SMA/SMK/Sederajat" {{ (old('last_education', $data['last_education'] ?? '') == 'SMA/SMK/Sederajat') ? 'selected' : '' }}>SMA/SMK/Sederajat</option>
                        <option value="Diploma" {{ (old('last_education', $data['last_education'] ?? '') == 'Diploma') ? 'selected' : '' }}>Diploma</option>
                        <option value="Sarjana" {{ (old('last_education', $data['last_education'] ?? '') == 'Sarjana') ? 'selected' : '' }}>Sarjana</option>
                        <option value="Lainnya" {{ (old('last_education', $data['last_education'] ?? '') == 'Lainnya') ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('last_education')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('registration.create.step1') }}" class="text-sm text-gray-600 hover:text-dark">&larr; Kembali</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition-transform transform hover:scale-105">
                        Lanjutkan &rarr;
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection

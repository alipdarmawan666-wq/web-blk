@extends('layouts.app-v2')

@section('content')
<section 
    class="my-16 max-w-4xl mx-auto px-4" 
    x-data="{ 
        openModal: {},
        searchTerm: '',
        programs: {{ $programs->toJson() }},
        isLoading: false,
        searchPrograms() {
            this.isLoading = true;
            fetch(`{{ route('api.programs.search') }}?q=${this.searchTerm}`)
                .then(response => response.json())
                .then(data => {
                    this.programs = data;
                    this.isLoading = false;
                });
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('id-ID', {
                day: 'numeric', month: 'long', year: 'numeric'
            });
        }
    }"
>
    <h1 class="text-4xl md:text-5xl font-extrabold text-center mb-12 text-dark">Pilihan Kejuruan</h1>

    <!-- Search Form -->
    <div class="mb-8">
        <div class="relative flex-grow">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari kejuruan..." 
                x-model="searchTerm"
                @input.debounce.300ms="searchPrograms()"
                class="w-full border border-gray-300 rounded-lg p-2 pr-10 focus:ring-blue-500 focus:border-blue-500 text-dark"
            >
            <div x-show="isLoading" class="absolute inset-y-0 right-0 flex items-center pr-3">
                <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>
    </div>

    <template x-if="programs.length === 0">
        <p class="text-center text-gray-600 text-lg" x-text="searchTerm ? 'Tidak ada program yang ditemukan untuk pencarian &quot;' + searchTerm + '&quot;.' : 'Belum ada program yang tersedia saat ini.'"></p>
    </template>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <template x-for="program in programs" :key="program.program_id">
            <div>
                {{-- Card container --}}
                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col text-dark h-full">
                    <img :src="program.image_url || 'https://via.placeholder.com/400x250?text=Gambar+Program'" :alt="program.title" class="w-full h-48 object-cover">
                    
                    <div class="p-6 flex flex-col flex-grow">
                        <div>
                            <h3 class="font-bold text-xl mb-2 min-h-[56px]" x-text="program.title"></h3>
                            <div class="text-sm text-gray-600 mb-2 space-y-1">
                                <p><strong>Tanggal:</strong> <span x-text="formatDate(program.start_date) + ' - ' + formatDate(program.end_date)"></span></p>
                            </div>
                        </div>

                        <div class="mt-auto pt-4"> 
                            <button @click="openModal[program.program_id] = true" class="w-full inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">
                                Lihat Detail Pelatihan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div x-show="openModal[program.program_id]" @keydown.escape.window="openModal[program.program_id] = false" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center px-4 py-6 z-50" style="display: none;">
                    <div class="bg-white rounded-lg shadow-xl max-w-lg w-full overflow-hidden text-dark" @click.away="openModal[program.program_id] = false">
                        <img :src="program.image_url || 'https://via.placeholder.com/400x250?text=Gambar+Program'" :alt="program.title" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <h2 class="text-2xl font-bold mb-2" x-text="program.title"></h2>
                            <div class="text-sm text-gray-600 mb-4 space-y-1">
                                <p><strong>Deskripsi:</strong></p>
                                <p class="text-gray-700 whitespace-pre-wrap text-base" x-text="program.description"></p>
                                <p><strong>Persyaratan:</strong></p>
                                <p class="text-gray-700 whitespace-pre-wrap text-base" x-text="program.requirements"></p>
                                <p><strong>Pelatih:</strong> <span x-text="program.instructors.map(i => i.full_name).join(', ') || 'N/A'"></span></p>
                                <p><strong>Diselenggarakan oleh:</strong> <span x-text="program.organizer ? program.organizer.nama_yayasan : 'N/A'"></span></p>
                            </div>
                            <div class="mt-6 flex justify-between items-center">
                                <a :href="`{{ route('registration.create.step1') }}?program_id=${program.program_id}`" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm">
                                    Daftar Sekarang
                                </a>
                                <button @click="openModal[program.program_id] = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</section>
@endsection

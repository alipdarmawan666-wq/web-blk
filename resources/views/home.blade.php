@extends('layouts.app-v2')

@section('content')
    <!-- Hero Section -->
    <section class="relative w-full h-[500px] md:h-[600px] overflow-hidden">
        {{-- Image slider as background --}}
        <div x-data="{
            images: [
                '{{ asset('images/barista.jpg') }}',
                '{{ asset('images/design.jpg') }}',
                '{{ asset('images/taylor.jpg') }}'
            ],
            currentIndex: 0,
            nextImage() {
                this.currentIndex = (this.currentIndex + 1) % this.images.length;
            },
            prevImage() {
                this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            },
            init() {
                // Auto-slide every 5 seconds
                setInterval(() => {
                    this.nextImage();
                }, 5000);
            }
        }" class="absolute inset-0 w-full h-full">
            <template x-for="(image, index) in images" :key="index">
                <img 
                    x-show="currentIndex === index" 
                    :src="image" 
                    :alt="'Gambar Pelatihan ' + (index + 1)" 
                    class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out"
                    x-transition:enter="opacity-0"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="opacity-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                >
            </template>
            {{-- Overlay for text readability --}}
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>

            <!-- Navigation Arrows -->
            <button @click="prevImage()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full focus:outline-none hover:bg-opacity-75 transition-colors z-20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full focus:outline-none hover:bg-opacity-75 transition-colors z-20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>

        {{-- Text Content positioned over the image --}}
        <div class="relative z-10 h-full flex items-center justify-start">
            <div class="max-w-4xl mx-auto px-4 w-full">
                <div class="text-white text-left max-w-xl">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-2 leading-tight">
                              Balai Latihan Kerja
                    </h1>
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-100">Dinas Tenaga Kerja Kabupaten Kediri</h3>
                    
                    <p class="text-lg md:text-xl mb-8 text-gray-100">
                        Bergabunglah dengan ribuan profesional yang telah meningkatkan karir mereka melalui pelatihan intensif dan terfokus dari instruktur ahli di bidangnya.
                    </p>
                    <a href="{{ route('kejuruan') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-xl transition-transform transform hover:scale-105 text-lg">
                        Lihat Semua Kejuruan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Card Benefit Section -->
    <section id="benefits" class="w-full py-12 md:py-24 bg-background">
        {{-- Menyesuaikan kontainer agar konsisten --}}
        <div class="max-w-4xl mx-auto px-4 md:px-6">
            <div class="flex flex-col items-center space-y-4 text-center mb-12">
                <h2 class="text-3xl font-bold tracking-tighter sm:text-5xl text-dark">Mengapa Memilih Kami?</h2>
                <p class="max-w-3xl text-gray-600 md:text-xl/relaxed lg:text-base/relaxed xl:text-xl/relaxed">
                    Kami menyediakan lingkungan belajar terbaik untuk kesuksesan karir Anda.
                </p>
            </div>
            {{-- Menghapus max-w-5xl dari grid agar mengikuti kontainer induk --}}
            <div class="mx-auto grid items-stretch gap-8 sm:grid-cols-2 md:grid-cols-3">
                <div class="text-center flex flex-col transition-all duration-300 hover:shadow-lg hover:-translate-y-2 rounded-lg bg-white p-6">
                    <div class="flex justify-center mb-4"><img src="https://img.icons8.com/3d-fluency/94/certificate.png" alt="Instruktur Bersertifikat" width="94" height="94" /></div>
                    <h3 class="text-xl font-bold text-dark">Instruktur Bersertifikat</h3>
                    <div class="flex-grow pt-4">
                        <p class="text-gray-600">Belajar dari para ahli industri yang memiliki sertifikasi dan pengalaman terbukti.</p>
                    </div>
                </div>
                <div class="text-center flex flex-col transition-all duration-300 hover:shadow-lg hover:-translate-y-2 rounded-lg bg-white p-6">
                    <div class="flex justify-center mb-4"><img src="https://img.icons8.com/3d-fluency/94/books.png" alt="Kurikulum Relevan" width="94" height="94" /></div>
                    <h3 class="text-xl font-bold text-dark">Kurikulum Relevan</h3>
                    <div class="flex-grow pt-4">
                        <p class="text-gray-600">Materi pelatihan disusun sesuai dengan kebutuhan industri kerja saat ini.</p>
                    </div>
                </div>
                <div class="text-center flex flex-col transition-all duration-300 hover:shadow-lg hover:-translate-y-2 rounded-lg bg-white p-6">
                    <div class="flex justify-center mb-4"><img src="https://img.icons8.com/3d-fluency/94/handshake.png" alt="Bantuan Penempatan Kerja" width="94" height="94" /></div>
                    <h3 class="text-xl font-bold text-dark">Bantuan Penempatan Kerja</h3>
                    <div class="flex-grow pt-4">
                        <p class="text-gray-600">Kami membantu menyalurkan lulusan terbaik ke perusahaan-perusahaan mitra kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- Program Unggulan Section -->
        <section id="featured-programs" class="w-full py-12 md:py-24" x-data='{ 
            openModal: {},
            activeSlide: 0,
            programs: {{!! json_encode($featuredPrograms) !!}},
            startX: 0,
            nextSlide() {
                if (this.programs.length > 0) {
                    this.activeSlide = (this.activeSlide + 1) % this.programs.length;
                }
            },
            prevSlide() {
                if (this.programs.length > 0) {
                    this.activeSlide = (this.activeSlide - 1 + this.programs.length) % this.programs.length;
                }
            },
            handleTouchStart(event) {
                this.startX = event.touches[0].clientX;
            },
            handleTouchEnd(event) {
                const endX = event.changedTouches[0].clientX;
                if (this.startX - endX > 50) { // Swiped left
                    this.nextSlide();
                } else if (endX - this.startX > 50) { // Swiped right
                    this.prevSlide();
                }
            }
        }'>
        <div class="max-w-4xl mx-auto px-4 md:px-6">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold tracking-tighter sm:text-5xl text-dark">Program Unggulan</h2>
                <a href="{{ route('kejuruan') }}" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center">
                    Lihat Lainnya
                    <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            @if($featuredPrograms->isEmpty())
                <p class="text-center text-gray-600 text-lg">Belum ada program unggulan yang tersedia saat ini. Silakan cek kembali nanti!</p>
            @else
                {{-- Desktop Grid View --}}
                <div class="hidden sm:grid mx-auto sm:grid-cols-2 lg:grid-cols-3 items-stretch gap-8">
                    @foreach ($featuredPrograms as $program)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col text-dark">
                            <img src="{{ $program->image_url ?: asset('images/placeholder.jpg') }}" alt="{{ $program->title }}" class="w-full h-48 object-cover">
                            <div class="p-6 flex flex-col flex-grow">
                                <div>
                                    <h3 class="text-xl font-bold text-dark mb-2 min-h-[56px]">
                                        {{ $program->title }}
                                    </h3>
                                    <p class="text-gray-600 text-sm">{{ Str::limit($program->description, 100) }}</p>
                                </div>
                                <div class="mt-auto pt-4">
                                    <button @click="openModal['{{ $program->program_id }}'] = true" class="w-full inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">
                                        Lihat Detail Pelatihan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div x-show="openModal['{{ $program->program_id }}']" @keydown.escape.window="openModal['{{ $program->program_id }}'] = false" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center px-4 py-6 z-50" style="display: none;">
                            <div class="bg-white rounded-lg shadow-xl max-w-lg w-full overflow-hidden text-dark" @click.away="openModal['{{ $program->program_id }}'] = false">
                                <img src="{{ $program->image_url ?: asset('images/placeholder.jpg') }}" alt="{{ $program->title }}" class="w-full h-56 object-cover">
                                <div class="p-6">
                                    <h2 class="text-2xl font-bold mb-2">{{ $program->title }}</h2>
                                    <div class="text-sm text-gray-600 mb-4 space-y-1">
                                        <p><strong>Deskripsi:</strong></p>
                                        <p class="text-gray-700 whitespace-pre-wrap text-base">{{ $program->description }}</p>
                                        <p><strong>Persyaratan:</strong></p>
                                        <p class="text-gray-700 whitespace-pre-wrap text-base">{{ $program->requirements }}</p>
                                        
                                        {{-- Informasi Pelatih --}}
                                        <p><strong>Pelatih:</strong> 
                                            @forelse ($program->instructors as $instructor)
                                                {{ $instructor->full_name }}{{ !$loop->last ? ', ' : '' }}
                                            @empty
                                                N/A
                                            @endforelse
                                        </p>
                                        {{-- Informasi Yayasan --}}
                                        <p><strong>Diselenggarakan oleh:</strong> {{ $program->organizer->nama_yayasan ?? 'N/A' }}</p>
                                    </div>
                                    <div class="mt-6 flex justify-between items-center">
                                        <a href="{{ route('registration.create.step1') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">
                                            Daftar Sekarang
                                        </a>
                                        <button @click="openModal['{{ $program->program_id }}'] = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Mobile Carousel View --}}
                <div class="relative sm:hidden overflow-hidden" 
                    @touchstart.passive="handleTouchStart"
                    @touchend.passive="handleTouchEnd"
                >
                    <div class="flex transition-transform duration-300 ease-in-out" :style="`transform: translateX(-${activeSlide * 100}%)`">
                        <template x-for="(program, index) in programs" :key="program.program_id">
                            <div class="w-full flex-shrink-0 px-2">
                                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col text-dark">
                                    <img :src="program.image_url || '{{ asset('images/placeholder.jpg') }}'" :alt="program.title" class="w-full h-48 object-cover">
                                    <div class="p-6 flex flex-col flex-grow">
                                        <div>
                                            <h3 class="text-xl font-bold text-dark mb-2 min-h-[56px]" x-text="program.title"></h3>
                                            <p class="text-gray-600 text-sm" x-text="program.description.substring(0, 100) + '...'"></p>
                                        </div>
                                        <div class="mt-auto pt-4">
                                            <button @click="openModal[program.program_id] = true" class="w-full inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">
                                                Lihat Detail Pelatihan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Carousel Navigation Dots --}}
                    <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
                        <template x-for="(program, index) in programs" :key="index">
                            <button @click="activeSlide = index" :class="{'bg-blue-600': activeSlide === index, 'bg-gray-300': activeSlide !== index}" class="w-3 h-3 rounded-full"></button>
                        </template>
                    </div>

                    <!-- Modals for Mobile Carousel -->
                    <template x-for="(program, index) in programs" :key="'modal-' + program.program_id">
                        <div x-show="openModal[program.program_id]" @keydown.escape.window="openModal[program.program_id] = false" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center px-4 py-6 z-50" style="display: none;">
                            <div class="bg-white rounded-lg shadow-xl max-w-lg w-full overflow-hidden text-dark" @click.away="openModal[program.program_id] = false">
                                <img :src="program.image_url || '{{ asset('images/placeholder.jpg') }}'" :alt="program.title" class="w-full h-56 object-cover">
                                <div class="p-6">
                                    <h2 class="text-2xl font-bold mb-2" x-text="program.title"></h2>
                                    <div class="text-sm text-gray-600 mb-4 space-y-1">
                                        <p><strong>Deskripsi:</strong></p>
                                        <p class="text-gray-700 whitespace-pre-wrap text-base" x-text="program.description"></p>
                                        <p><strong>Persyaratan:</strong></p>
                                        <p class="text-gray-700 whitespace-pre-wrap text-base" x-text="program.requirements"></p>
                                        
                                        {{-- Informasi Pelatih --}}
                                        <p><strong>Pelatih:</strong> 
                                            <template x-if="program.instructors && program.instructors.length > 0">
                                                <template x-for="(instructor, i) in program.instructors" :key="instructor.id">
                                                    <span x-text="instructor.full_name + (i === program.instructors.length - 1 ? '' : ', ')"></span>
                                                </template>
                                            </template>
                                            <template x-if="!program.instructors || program.instructors.length === 0">
                                                <span>N/A</span>
                                            </template>
                                        </p>
                                        {{-- Informasi Yayasan --}}
                                        <p><strong>Diselenggarakan oleh:</strong> <span x-text="program.organizer ? program.organizer.nama_yayasan : 'N/A'"></span></p>
                                    </div>
                                    <div class="mt-6 flex justify-between items-center">
                                        <a href="{{ route('registration.create.step1') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">
                                            Daftar Sekarang
                                        </a>
                                        <button @click="openModal[program.program_id] = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            @endif
        </div>
    </section>

    <!-- Registration Flow Section -->
    <section id="registration-flow" class="w-full py-12 md:py-24 bg-background">
        <div class="max-w-4xl mx-auto px-4 md:px-6">
            <div class="flex flex-col items-center space-y-4 text-center mb-12">
                <h2 class="text-3xl font-bold tracking-tighter sm:text-5xl text-dark">Alur Pendaftaran</h2>
                <p class="max-w-3xl text-gray-600 md:text-xl/relaxed lg:text-base/relaxed xl:text-xl/relaxed">
                    Ikuti langkah-langkah mudah berikut untuk mendaftar pelatihan.
                </p>
            </div>
            <div class="relative flex flex-col items-start space-y-8 md:space-y-12 text-dark border-l-2 border-blue-200 pl-8 md:pl-12 ml-4 md:ml-6">
                <!-- Step 1 -->
                <div class="relative flex items-start w-full">
                    <div class="absolute -left-12 md:-left-16 top-0 flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full text-lg font-bold z-10">
                        1
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 w-full ml-4">
                        <h3 class="text-xl font-bold mb-2">Pilih Kejuruan</h3>
                        <p class="text-gray-600">Pilih program pelatihan yang sesuai dengan minat dan tujuan karir Anda dari daftar kejuruan yang tersedia.</p>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="relative flex items-start w-full">
                    <div class="absolute -left-12 md:-left-16 top-0 flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full text-lg font-bold z-10">
                        2
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 w-full ml-4">
                        <h3 class="text-xl font-bold mb-2">Isi Formulir Pendaftaran</h3>
                        <p class="text-gray-600">Lengkapi formulir pendaftaran online dengan data diri yang akurat dan dokumen yang diperlukan.</p>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="relative flex items-start w-full">
                    <div class="absolute -left-12 md:-left-16 top-0 flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full text-lg font-bold z-10">
                        3
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 w-full ml-4">
                        <h3 class="text-xl font-bold mb-2">Ikuti Tes</h3>
                        <p class="text-gray-600">Ikuti tes seleksi yang diberikan untuk menguji kemampuan dan kesiapan Anda.</p>
                    </div>
                </div>
                <!-- Step 4 -->
                <div class="relative flex items-start w-full">
                    <div class="absolute -left-12 md:-left-16 top-0 flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full text-lg font-bold z-10">
                        4
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-6 w-full ml-4">
                        <h3 class="text-xl font-bold mb-2">Tunggu Konfirmasi</h3>
                        <p class="text-gray-600">Setelah mendaftar dan mengikuti tes, tunggu konfirmasi dari tim kami mengenai status pendaftaran Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="my-20 max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-dark">Frequently Asked Questions (FAQ)</h2>
        <div class="space-y-4">
            @forelse ($faqs as $faq)
                <div x-data="{ open: false }" class="bg-white rounded-lg shadow-sm text-dark">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-left p-5">
                        <h3 class="font-semibold text-lg">{{ $faq->question }}</h3>
                        <svg class="w-6 h-6 transition-transform duration-300" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="px-5 pb-5 text-gray-600">
                        {!! nl2br(e($faq->answer)) !!}
                    </div>
                </div>
            @empty
                <div class="text-center bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded-md shadow-md">
                    <p class="font-bold text-xl">Belum Ada Pertanyaan Umum</p>
                    <p class="mt-2">Saat ini belum ada pertanyaan umum yang tersedia. Silakan periksa kembali nanti.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection

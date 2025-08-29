@extends('layouts.publik')
<title> BERANDA - {!! $setup->nama !!} </title>
@section('content')
    @if ($setup->slide == 'Slide')
        <section class="slider">
            <div id="slider" class="flexslider">
                <ul class="slides">
                    @foreach ($slide as $data)
                        <li>
                            <img src="{{ url($setup->temp) }}/{{ $data->gambar }}" alt="SLIDE">
                            <div class="meta">
                                <h3>{{ $data->uraian }}</h3>
                                <div class="info">
                                    <p>{{ $data->deskripsi }}</p>
                                </div>

                                <a href="{{ $data->link }}" class="btn_1">Read more</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div id="icon_drag_mobile">GESER</div>
            </div>

            <div id="carousel_slider_wp">
                <div id="carousel_slider" class="flexslider">
                    <ul class="slides">
                        @foreach ($slide as $data)
                            <li>
                                <img src="{{ url($setup->temp) }}/{{ $data->gambar }}">
                                <div class="caption">
                                    <!-- <h3></h3> -->
                                    <small>{{ $data->uraian }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
    @else
        <!-- Video Header Section -->
        <section class="relative h-screen w-full overflow-hidden">
            <video class="absolute top-0 left-0 min-w-full min-h-full object-cover" autoplay loop muted playsinline>
                <source src="{{ asset('video/tes.mp4') }}" type="video/mp4">
                <source src="{{ asset('video/alimni.mp4') }}" type="video/mp4">
                <source src="{{ asset('video/delisman.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-black bg-opacity-50">
                <div class="container mx-auto h-full flex items-center justify-center text-center">
                    <div class="text-white space-y-4">
                        <p class="text-xl md:text-2xl animate-fade-in">Selamat Datang di</p>
                        <h3 class="text-4xl md:text-6xl font-bold animate-fade-in-up">{{ $setup->nama }}</h3>
                        <p class="text-lg md:text-xl animate-fade-in">Temukan Data Anda</p>
                        <a href="{{ url('list-alumni') }}"
                            class="inline-block px-8 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition-colors animate-bounce">
                            KLIK DISINI
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Akhir Slide -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold inline-block pb-2 border-b-4 border-blue-600">
                    BERITA / KEGIATAN
                </h2>
            </div>

            <!-- Slider Container -->
            <div class="relative" x-data="{ activeSlide: 0 }">
                <!-- Cards Container -->
                <div class="overflow-hidden">
                    <div class="flex transition-transform duration-500 ease-out -mx-4"
                        :style="`transform: translateX(-${activeSlide * 100}%)`">
                        @foreach ($berita as $data)
                            <div class="w-full lg:w-1/3 md:w-1/2 flex-none px-4">
                                <div class="bg-white rounded-lg shadow-lg overflow-hidden h-full">
                                    <div class="relative">
                                        <img src="{{ asset('uploads/') }}/{{ $data->gambar }}"
                                            class="w-full h-48 object-cover" alt="{{ $data->judul }}">
                                        <span
                                            class="absolute top-0 left-0 bg-blue-600 text-white px-3 py-1 text-sm rounded-br-lg">
                                            {{ $data->kategori->nama_kategori }}
                                        </span>
                                    </div>
                                    <div class="p-6">
                                        <h3 class="text-xl font-bold mb-2 hover:text-blue-600 transition-colors">
                                            <a href="{{ route('publik.detail', $data->slug) }}">
                                                {{ $data->judul }}
                                            </a>
                                        </h3>
                                        <p class="text-gray-600 text-sm mb-4">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($data->deskripsi), 100, '...') }}
                                        </p>
                                        <div class="flex justify-between items-center text-sm text-gray-500">
                                            <span><i class="icon_clock_alt"></i>
                                                {{ $data->created_at->format('d M Y') }}</span>
                                            <span class="text-blue-600 font-medium">{{ $data->user->name }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <button @click="activeSlide = Math.max(activeSlide - 1, 0)"
                    class="absolute left-0 top-1/2 -translate-y-1/2 bg-white/80 p-3 rounded-full shadow-lg hover:bg-white transition-all -ml-6 focus:outline-none"
                    :class="{ 'opacity-0 cursor-default': activeSlide === 0 }">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button @click="activeSlide = Math.min(activeSlide + 1, {{ count($berita) - 3 }})"
                    class="absolute right-0 top-1/2 -translate-y-1/2 bg-white/80 p-3 rounded-full shadow-lg hover:bg-white transition-all -mr-6 focus:outline-none"
                    :class="{ 'opacity-0 cursor-default': activeSlide === {{ count($berita) - 3 }} }">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Dots Navigation -->
                <div class="flex justify-center mt-8 space-x-2">
                    @for ($i = 0; $i <= count($berita) - 3; $i++)
                        <button @click="activeSlide = {{ $i }}"
                            class="w-2 h-2 rounded-full transition-all focus:outline-none"
                            :class="activeSlide === {{ $i }} ? 'bg-blue-600 w-4' : 'bg-gray-300'">
                        </button>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold">ALBUM</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($album as $data)
                    <a href="{{ route('publik.showalbum', $data->slug) }}"
                        class="group block bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-all duration-300">
                        <div class="relative">
                            <img src="{{ url('wp-upload/kamera.png') }}"
                                class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300"
                                alt="Album Image">
                            <span class="absolute top-2 left-2 bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                {{ $data->album_count }} Photo
                            </span>
                        </div>
                        <div class="p-4 bg-gray-900">
                            <h5 class="text-white font-bold mb-2 truncate">{{ $data->nama_kategori }}</h5>
                            <div class="flex justify-between items-center">
                                <div class="flex text-yellow-400">
                                    <i class="icon_star"></i>
                                    <i class="icon_star"></i>
                                    <i class="icon_star"></i>
                                    <i class="icon_star"></i>
                                </div>
                                <span class="text-gray-400 text-sm">
                                    {{ $data->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8 flex justify-center">
                {{ $album->links() }}
            </div>
        </div>
    </section>
@endsection

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 1s ease-out;
    }

    .animate-fade-in-up {
        animation: fade-in-up 1s ease-out;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const videos = [
            "{{ asset('video/1.mp4') }}",
            "{{ asset('video/2.mp4') }}",
            "{{ asset('video/3.mp4') }}"
        ];

        let currentVideoIndex = 0;
        const videoElement = document.querySelector('video');

        // Fungsi untuk mengganti video
        function changeVideo() {
            videoElement.src = videos[currentVideoIndex];
            videoElement.play().catch(function(error) {
                console.log("Video autoplay failed:", error);
            });

            // Increment index dan reset jika mencapai akhir array
            currentVideoIndex = (currentVideoIndex + 1) % videos.length;
        }

        // Ganti video setiap video selesai
        videoElement.addEventListener('ended', changeVideo);

        // Mulai video pertama
        videoElement.play().catch(function(error) {
            console.log("Initial video autoplay failed:", error);
        });

        // Cek apakah video dapat diputar
        videoElement.addEventListener('error', function(e) {
            console.error('Error playing video:', e);
            console.log('Video source:', videoElement.currentSrc);
        });
    });
</script>

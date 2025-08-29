@extends('layouts.publik')
@section('title', 'DAFTAR ALBUM')
@section('content')

    <!-- Hero Section -->
    <section class="relative h-[300px] bg-gradient-to-r from-blue-600 to-blue-800">
        <!-- Background Overlay -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Content -->
        <div class="relative h-full flex items-center justify-center">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    {{ $kelompok->nama_kategori }}
                </h1>
                <nav class="flex justify-center" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-white/80">
                        <li><a href="{{ url('/') }}" class="hover:text-white">Beranda</a></li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <a href="{{ url('album') }}" class="hover:text-white">Album</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ $kelompok->nama_kategori }}</span>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-16 px-4 md:px-8 max-w-7xl mx-auto">
        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($album as $data)
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <!-- Image -->
                    <img src="{{ asset('uploads/') }}/{{ $data->gambar }}" alt="{{ $data->uraian }}"
                        class="w-full h-64 object-cover transform transition-transform duration-300 group-hover:scale-110">

                    <!-- Overlay -->
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <!-- Zoom Icon -->
                            <a href="{{ asset('uploads/') }}/{{ $data->gambar }}"
                                class="lightbox inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm transition-colors mb-2"
                                data-title="{{ $data->uraian }}">
                                <i class="fas fa-search-plus text-white"></i>
                            </a>

                            <!-- Description -->
                            @if ($data->uraian)
                                <p class="text-sm font-medium">
                                    {{ $data->uraian }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $album->links() }}
        </div>
    </section>

    @push('styles')
        <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
        <script>
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'albumLabel': "Gambar %1 dari %2"
            });
        </script>
    @endpush

@endsection

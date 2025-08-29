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
                    DAFTAR ALBUM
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
                            <span>Album</span>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>

    <!-- Album Grid Section -->
    <section class="py-16 px-4 md:px-8 max-w-7xl mx-auto">
        <!-- Section Title -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">ALBUM GALERI</h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
        </div>

        <!-- Album Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($album as $data)
                <a href="{{ route('publik.showalbum', $data->slug) }}"
                    class="group bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative">
                        <!-- Album Cover -->
                        <img src="{{ url('wp-upload/kamera.png') }}" class="w-full h-48 object-cover"
                            alt="{{ $data->nama_kategori }}">

                        <!-- Photo Count Badge -->
                        <div
                            class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $data->album_count }} Photo
                        </div>

                        <!-- Gradient Overlay -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        </div>
                    </div>

                    <!-- Album Info -->
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">
                            {{ $data->nama_kategori }}
                        </h3>

                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock mr-2"></i>
                            <span>Dibuat {{ $data->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Rating Stars -->
                        <div class="flex items-center mt-2">
                            @for ($i = 0; $i < 4; $i++)
                                <i class="fas fa-star text-yellow-400"></i>
                            @endfor
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $album->links() }}
        </div>
    </section>

@endsection

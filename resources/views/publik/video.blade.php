@extends('layouts.publik')
@section('title', "Video - {$setup->nama}")
@section('content')

    <!-- Hero Section -->
    <section class="relative pt-40 pb-32 bg-cover bg-center bg-fixed"
        style="background-image: url('{{ asset('wp-upload/okdeh.png') }}')">
        <div class="absolute inset-0 bg-gradient-to-br from-black/20 to-black/10"></div>
        <div class="container relative mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex flex-col items-center text-white">
                <div class="w-24 h-1 bg-orange-500 mb-8 animate-pulse"></div>
                <h1 class="text-4xl md:text-5xl font-bold text-center animate-fade-in">
                    Galeri Video
                </h1>
                <p class="mt-4 text-lg text-gray-300 text-center max-w-2xl">
                    Kumpulan video kegiatan dan dokumentasi
                </p>
            </div>
        </div>
    </section>

    <!-- Video Grid Section -->
    <section class="bg-gray-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach ($video as $data)
                    <div
                        class="bg-white rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition-all duration-300">
                        <div class="aspect-video relative">
                            <iframe class="w-full h-full" src="{{ $data->link }}" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="p-6">
                            <h3
                                class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors duration-300">
                                {{ $data->uraian }}
                            </h3>
                            @if (isset($data->tanggal))
                                <p class="mt-2 text-sm text-gray-600">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    {{ \Carbon\Carbon::parse($data->tanggal)->format('d F Y') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $video->links() }}
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            @keyframes fade-in {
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
                animation: fade-in 0.6s ease-out;
            }
        </style>
    @endpush

@endsection

@extends('layouts.publik')
<title>{!! $detail_laman->judul !!} - {!! $setup->nama !!} </title>
<meta property="og:title" content="{!! $detail_laman->judul !!}" />
<meta property="og:image" content="{{ url($setup->temp . $detail_laman->gambar) }}" />
<meta name="keywords" content="{!! $detail_laman->judul !!}, {!! $setup->nama !!} Ardiansyah" />

@section('content')
    <!-- Hero Section dengan margin top untuk navbar -->
    <section class="relative pt-32 pb-24 bg-cover bg-center bg-fixed"
        style="background-image: url('{{ asset('wp-upload/okdeh.png') }}')">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 to-black/50"></div>
        <div class="container mx-auto px-4 relative">
            <div class="flex flex-col items-center">
                <div class="w-24 h-1 bg-orange-500 mb-4"></div>
                <h1 class="text-4xl md:text-5xl font-bold text-white text-center">
                    {{ $detail_laman->judul }}
                </h1>
            </div>
        </div>
    </section>

    @if ($detail_laman->status == 'On')
        <!-- Content Section -->
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Main Content -->
                    <div class="w-full lg:w-2/3">
                        <article class="bg-white rounded-xl shadow-lg overflow-hidden">
                            @if ($detail_laman->gambar)
                                <div class="w-full h-[400px] relative overflow-hidden">
                                    <img src="{{ url($setup->temp) }}/{{ $detail_laman->gambar }}" alt="{{ $setup->nama }}"
                                        class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="p-8">
                                <div class="prose prose-lg max-w-none">
                                    {!! $detail_laman->konten !!}
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Sidebar -->
                    <div class="w-full lg:w-1/3 space-y-6">
                        <!-- Berita Terbaru Card -->
                        <div class="bg-white rounded-xl shadow-lg">
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-xl font-bold text-gray-800">Berita Terbaru</h3>
                                    <span class="bg-blue-600 text-white px-3 py-1 text-sm rounded-full">News</span>
                                </div>
                                <div class="space-y-4">
                                    @foreach ($berita as $data)
                                        <a href="{{ route('publik.detail', $data->slug) }}"
                                            class="block p-4 hover:bg-gray-50 rounded-lg transition-colors">
                                            <h4 class="font-semibold text-gray-800 line-clamp-2">
                                                {{ $data->judul }}
                                            </h4>
                                            <p class="text-sm text-gray-500 mt-2">
                                                {{ $data->created_at->format('d M Y') }}
                                            </p>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Card -->
                        <div class="bg-white rounded-xl shadow-lg">
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-6">Media Kami</h3>
                                <div class="space-y-3">
                                    <a href="{{ $setup->facebook }}" target="_blank"
                                        class="flex items-center gap-4 p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                        <i class="social_facebook text-2xl text-blue-600"></i>
                                        <span class="font-medium text-gray-700">Facebook</span>
                                    </a>
                                    <a href="{{ $setup->youtube }}" target="_blank"
                                        class="flex items-center gap-4 p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                        <i class="social_youtube text-2xl text-red-600"></i>
                                        <span class="font-medium text-gray-700">YouTube</span>
                                    </a>
                                    <a href="{{ $setup->instagram }}" target="_blank"
                                        class="flex items-center gap-4 p-4 bg-pink-50 rounded-lg hover:bg-pink-100 transition-colors">
                                        <i class="social_instagram text-2xl text-pink-600"></i>
                                        <span class="font-medium text-gray-700">Instagram</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <!-- 404 Section -->
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-8 text-center">
                    <div class="text-6xl font-bold text-gray-800 mb-4">404</div>
                    <div class="text-red-500 text-xl mb-4">
                        <i class="icon_error-triangle_alt"></i>
                    </div>
                    <p class="text-gray-600 text-lg">
                        Halaman ini tidak ditemukan atau sudah dinonaktifkan.
                    </p>
                </div>
            </div>
        </section>
    @endif

    <style>
        /* Base styles for content */
        .prose {
            color: #374151;
            max-width: none;
        }

        .prose p {
            margin-bottom: 1.5em;
            line-height: 1.75;
        }

        .prose h1,
        .prose h2,
        .prose h3,
        .prose h4 {
            color: #111827;
            font-weight: 600;
            margin-top: 2em;
            margin-bottom: 1em;
        }

        .prose img {
            margin: 2em auto;
            border-radius: 0.5rem;
            max-width: 100%;
            height: auto;
        }

        .prose a {
            color: #2563eb;
            text-decoration: underline;
        }

        .prose ul,
        .prose ol {
            margin: 1.5em 0;
            padding-left: 1.5em;
        }

        .prose li {
            margin: 0.5em 0;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection

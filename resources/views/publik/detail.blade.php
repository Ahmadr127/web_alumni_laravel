@extends('layouts.publik')

@section('meta')
    <title>{!! $detail_laman->judul !!} - {!! $setup->nama !!}</title>
    <meta property="og:title" content="{!! $detail_laman->judul !!}" />
    <meta property="og:image" content="{{ url($setup->temp . $detail_laman->gambar) }}" />
    <meta name="keywords" content="{!! $detail_laman->judul !!}, {!! $setup->nama !!}" />
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="relative pt-40 pb-32 bg-cover bg-center bg-fixed w-full"
        style="background-image: url('{{ asset('wp-upload/okdeh.png') }}')">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="container relative mx-auto px-8 max-w-[1400px]">
            <div class="flex flex-col items-center">
                <div class="w-32 h-1 bg-orange-500 mb-6"></div>
                <h1 class="text-5xl md:text-6xl font-bold text-white text-center animate-fade-in">
                    {{ $detail_laman->judul }}
                </h1>
            </div>
        </div>
    </section>

    @if ($detail_laman->status == 'Aktif')
        <div class="bg-gray-50 py-20">
            <div class="container mx-auto px-8 max-w-[1400px]">
                <div class="flex flex-col lg:flex-row gap-10">
                    <!-- Main Content -->
                    <div class="w-full lg:w-3/4">
                        <article class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="p-8">
                                <h2 class="text-3xl font-bold text-gray-800 mb-4">{{ $detail_laman->judul }}</h2>

                                <div class="flex items-center gap-2 text-gray-600 text-sm mb-6">
                                    <span>{{ $detail_laman->kategori->nama_kategori }}</span>
                                    <span>•</span>
                                    <span>{{ $detail_laman->created_at->format('d M Y') }}</span>
                                </div>

                                @if ($detail_laman->gambar)
                                    <div class="mb-6">
                                        <img src="{{ asset('uploads/' . $detail_laman->gambar) }}" alt="{{ $setup->nama }}"
                                            class="w-full h-auto rounded-lg">
                                    </div>
                                @endif

                                <div class="prose max-w-none">
                                    {!! $detail_laman->konten !!}
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Sidebar -->
                    <div class="w-full lg:w-1/4 space-y-6">
                        <!-- Berita Terbaru -->
                        <div class="bg-white rounded-xl shadow-lg">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h3 class="text-xl font-bold text-gray-800">Berita Terbaru</h3>
                                    <span class="bg-blue-600 text-white px-3 py-1 text-sm rounded-full">News</span>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    @foreach ($berita as $data)
                                        <a href="{{ route('publik.detail', $data->slug) }}"
                                            class="block py-4 hover:bg-gray-50 transition duration-300">
                                            <h4 class="font-medium text-gray-800 line-clamp-2">{{ $data->judul }}</h4>
                                            <p class="text-sm text-gray-500 mt-1">
                                                {{ \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}
                                            </p>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Media Sosial -->
                        <div class="bg-white rounded-xl shadow-lg">
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-6">Media Kami</h3>
                                <div class="space-y-3">
                                    @if ($setup->facebook)
                                        <a href="{{ $setup->facebook }}" target="_blank"
                                            class="flex items-center gap-3 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-300">
                                            <i
                                                class="fab fa-facebook-f w-6 h-6 flex items-center justify-center text-xl text-blue-600"></i>
                                            <span class="font-medium text-gray-700">Facebook</span>
                                        </a>
                                    @endif

                                    @if ($setup->youtube)
                                        <a href="{{ $setup->youtube }}" target="_blank"
                                            class="flex items-center gap-3 p-3 bg-red-50 rounded-lg hover:bg-red-100 transition duration-300">
                                            <i
                                                class="fab fa-youtube w-6 h-6 flex items-center justify-center text-xl text-red-600"></i>
                                            <span class="font-medium text-gray-700">YouTube</span>
                                        </a>
                                    @endif

                                    @if ($setup->instagram)
                                        <a href="{{ $setup->instagram }}" target="_blank"
                                            class="flex items-center gap-3 p-3 bg-pink-50 rounded-lg hover:bg-pink-100 transition duration-300">
                                            <i
                                                class="fab fa-instagram w-6 h-6 flex items-center justify-center text-xl text-pink-600"></i>
                                            <span class="font-medium text-gray-700">Instagram</span>
                                        </a>
                                    @endif

                                    @if ($setup->twitter)
                                        <a href="{{ $setup->twitter }}" target="_blank"
                                            class="flex items-center gap-3 p-3 bg-sky-50 rounded-lg hover:bg-sky-100 transition duration-300">
                                            <i
                                                class="fab fa-twitter w-6 h-6 flex items-center justify-center text-xl text-sky-600"></i>
                                            <span class="font-medium text-gray-700">Twitter</span>
                                        </a>
                                    @endif

                                    @if ($setup->tiktok)
                                        <a href="{{ $setup->tiktok }}" target="_blank"
                                            class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-300">
                                            <i
                                                class="fab fa-tiktok w-6 h-6 flex items-center justify-center text-xl text-gray-800"></i>
                                            <span class="font-medium text-gray-700">TikTok</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- 404 Section -->
        <div class="bg-gray-50 py-16">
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
        </div>
    @endif

    @push('styles')
        <style>
            .prose {
                @apply text-gray-700 leading-relaxed;
            }

            .prose p {
                @apply mb-4;
            }

            .prose h1,
            .prose h2,
            .prose h3,
            .prose h4 {
                @apply font-bold text-gray-900 mb-4 mt-6;
            }

            .prose img {
                @apply rounded-lg my-6 mx-auto;
            }

            .prose a {
                @apply text-blue-600 underline;
            }

            .prose ul,
            .prose ol {
                @apply my-4 pl-6;
            }

            .prose li {
                @apply my-2;
            }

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

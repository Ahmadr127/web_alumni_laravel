@extends('layouts.publik')
<title> BERITA - {!! $setup->nama !!} </title>
@section('content')
    <!-- Hero Section -->
    <section class="relative py-40 bg-cover bg-center bg-fixed"
        style="background-image: url('{{ asset('wp-upload/okdeh.png') }}')">
        <div class="absolute inset-0 bg-gradient-to-b from-black/10 to-black/50"></div>
        <div class="container mx-auto px-4 relative">
            <div class="flex flex-col items-center">
                <div class="w-24 h-1 bg-orange-500 mb-4 animate-pulse"></div>
                <h1 class="text-5xl font-bold text-white text-center mb-4">BERITA</h1>
                <p class="text-gray-200 text-center max-w-2xl">Temukan informasi terbaru seputar kegiatan kampus, artikel
                    programming, dan cerita alumni</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container mx-auto px-4 -mt-16 relative z-10" x-data="newsFilter()">
        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-xl p-6 mb-12">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <!-- Search Bar -->
                <div class="w-full md:w-80">
                    <div class="relative">
                        <input type="text" x-model="searchQuery"
                            class="w-full pl-12 pr-4 py-3 rounded-lg bg-gray-50 border-2 border-gray-200 focus:border-blue-500 focus:ring-0 transition-colors"
                            placeholder="Cari berita...">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 transform -translate-y-1/2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="flex flex-wrap gap-2 flex-1 justify-start">
                    <button @click="selectedCategory = 'all'"
                        :class="selectedCategory === 'all' ? 'bg-blue-600 text-white ring-2 ring-blue-600 ring-offset-2' :
                            'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-6 py-2.5 rounded-lg font-medium transition-all duration-200">
                        Semua
                    </button>
                    @foreach ($kategori as $kat)
                        <button @click="selectedCategory = '{{ $kat->nama_kategori }}'"
                            :class="selectedCategory === '{{ $kat->nama_kategori }}' ?
                                'bg-blue-600 text-white ring-2 ring-blue-600 ring-offset-2' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-6 py-2.5 rounded-lg font-medium transition-all duration-200">
                            {{ $kat->nama_kategori }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($berita as $data)
                <div x-show="isVisible('{{ $data->judul }}', '{{ $data->kategori->nama_kategori }}')"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    class="bg-white rounded-xl shadow-lg overflow-hidden group hover:shadow-2xl transition-all duration-300">
                    <a href="{{ route('publik.detail', $data->slug) }}" class="block relative overflow-hidden">
                        <img src="{{ asset('uploads/' . $data->gambar) }}"
                            class="w-full h-56 object-cover transform group-hover:scale-105 transition-transform duration-500"
                            alt="{{ $data->judul }}">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                        <span
                            class="absolute top-4 left-4 bg-blue-600 text-white px-4 py-1.5 text-sm rounded-lg font-medium shadow-lg">
                            {{ $data->kategori->nama_kategori }}
                        </span>
                    </a>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 group-hover:text-blue-600 transition-colors line-clamp-2">
                            <a href="{{ route('publik.detail', $data->slug) }}">
                                {{ $data->judul }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ \Illuminate\Support\Str::limit(strip_tags($data->deskripsi), 120, '...') }}
                        </p>
                        <div class="flex justify-between items-center text-sm border-t pt-4 mt-4">
                            <span class="text-gray-500 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $data->created_at->format('d M Y') }}
                            </span>
                            <span class="text-blue-600 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                {{ $data->user->name }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-16">
            {{ $berita->links() }}
        </div>
    </div>

    <script>
        function newsFilter() {
            return {
                searchQuery: '',
                selectedCategory: 'all',
                isVisible(title, category) {
                    const matchesSearch = title.toLowerCase().includes(this.searchQuery.toLowerCase());
                    const matchesCategory = this.selectedCategory === 'all' || category === this.selectedCategory;
                    return matchesSearch && matchesCategory;
                }
            }
        }
    </script>
@endsection

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

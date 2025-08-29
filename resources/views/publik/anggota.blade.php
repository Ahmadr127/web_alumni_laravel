@extends('layouts.publik')
@section('title', 'Daftar Alumni')
@section('content')

    <!-- Hero Section -->
    <section class="relative pt-40 pb-32 bg-gradient-to-br from-blue-900 to-gray-900">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="container relative mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex flex-col items-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-8 text-center">Data Alumni</h1>

                <!-- Progress Steps -->
                <div class="flex justify-center items-center w-full max-w-3xl mb-12">
                    <div class="flex items-center w-full">
                        <!-- Daftar Step -->
                        <div class="flex-1">
                            <a href="{{ url('register') }}" class="flex flex-col items-center group">
                                <div
                                    class="w-12 h-12 rounded-full bg-orange-500 group-hover:bg-orange-600 flex items-center justify-center mb-3 transition-all duration-300 shadow-lg">
                                    <i class="fas fa-user-plus text-lg text-white"></i>
                                </div>
                                <span class="text-sm font-medium">DAFTAR</span>
                                <div class="w-full border-t-2 border-orange-500 mt-6"></div>
                            </a>
                        </div>

                        <!-- Aktivasi Step -->
                        <div class="flex-1">
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-12 h-12 rounded-full bg-orange-500 flex items-center justify-center mb-3 shadow-lg">
                                    <i class="fas fa-check text-lg text-white"></i>
                                </div>
                                <span class="text-sm font-medium">AKTIVASI</span>
                                <div class="w-full border-t-2 border-orange-500 mt-6"></div>
                            </div>
                        </div>

                        <!-- Login Step -->
                        <div class="flex-1">
                            <a href="{{ url('login') }}" class="flex flex-col items-center group">
                                <div
                                    class="w-12 h-12 rounded-full bg-orange-500 group-hover:bg-orange-600 flex items-center justify-center mb-3 transition-all duration-300 shadow-lg">
                                    <i class="fas fa-sign-in-alt text-lg text-white"></i>
                                </div>
                                <span class="text-sm font-medium">LOGIN</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Search Form -->
                <form action="{{ url('/list-alumni') }}" method="GET" class="w-full max-w-2xl">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1 relative">
                            <input name="s"
                                class="w-full px-6 py-4 rounded-xl bg-white/10 backdrop-blur-sm text-white placeholder-white/70 border border-white/20 focus:outline-none focus:border-orange-500 transition-all duration-300"
                                type="text" placeholder="Cari Nama Alumni...">
                            <i class="fas fa-search absolute right-6 top-1/2 -translate-y-1/2 text-white/70"></i>
                        </div>
                        <button type="submit"
                            class="px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white rounded-xl transition-all duration-300 shadow-lg hover:shadow-orange-500/25">
                            <i class="fas fa-search mr-2"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <div class="bg-gray-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar - Moved to left -->
                <div class="w-full lg:w-1/4">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden sticky top-24">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 text-center mb-6">Program Studi</h3>
                            <div class="space-y-3">
                                @foreach ($jurusan as $data)
                                    <a href="{{ route('publik.anggota', $data->slug) }}"
                                        class="block w-full px-5 py-3 text-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-xl transition-all duration-300 shadow hover:shadow-blue-500/25">
                                        {{ $data->uraian }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="w-full lg:w-3/4">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-8">Daftar Alumni</h2>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                #</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                NPM/NIM</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Nama Lengkap</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Program Studi</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Tahun Lulus</th>
                                            <th
                                                class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                                Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach ($alumni as $data)
                                            <tr class="hover:bg-gray-50/50 transition-colors duration-200">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $loop->iteration }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    {{ $data->nim }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $data->name }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $data->jurusan->uraian }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $data->tahun_lulus }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <a href="{{ route('publik.profil', $data->id) }}"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-700 transition-colors duration-200">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-6">
                                {{ $alumni->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

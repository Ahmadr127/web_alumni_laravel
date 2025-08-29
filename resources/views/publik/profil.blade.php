@extends('layouts.publik')
@section('title', "{$profil->name} - {$profil->nim} - {$setup->nama}")
@section('content')

    <!-- Hero Section -->
    <section class="relative pt-40 pb-32 bg-gradient-to-br from-blue-900 to-gray-900">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="container relative mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex flex-col items-center text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-8 text-center">{{ $profil->name }}</h1>

                <!-- Info Steps -->
                <div class="flex justify-center items-center w-full max-w-3xl gap-8">
                    <!-- NIM -->
                    <div class="flex-1">
                        <div class="flex flex-col items-center bg-white/10 backdrop-blur-sm rounded-xl p-4">
                            <span class="text-sm text-gray-300 mb-1">NIM</span>
                            <span class="text-xl font-bold">{{ $profil->nim }}</span>
                        </div>
                    </div>

                    <!-- Tahun Lulus -->
                    <div class="flex-1">
                        <div class="flex flex-col items-center bg-white/10 backdrop-blur-sm rounded-xl p-4">
                            <span class="text-sm text-gray-300 mb-1">Tahun Lulus</span>
                            <span class="text-xl font-bold">{{ $profil->tahun_lulus }}</span>
                        </div>
                    </div>

                    <!-- Level -->
                    <div class="flex-1">
                        <div class="flex flex-col items-center bg-white/10 backdrop-blur-sm rounded-xl p-4">
                            <span class="text-sm text-gray-300 mb-1">Status</span>
                            <span class="text-xl font-bold">{{ $profil->level }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <div class="bg-gray-50 py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Main Content - Biodata -->
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Biodata Alumni</h2>
                            <div class="overflow-hidden">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th colspan="2" class="px-6 py-4 text-left">
                                                <div class="flex items-center text-blue-600">
                                                    <i class="fas fa-info-circle mr-2"></i>
                                                    <span class="text-sm font-medium">Login untuk memperbaharui data
                                                        Anda</span>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 w-1/3 text-sm font-medium text-gray-600">Nama Lengkap</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->name }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">NIM</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->nim }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">Jenis Kelamin</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->jenis_kelamin }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">Tahun Lulus</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->tahun_lulus }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">Agama</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->agama }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">Program Studi</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->jurusan->uraian }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">Judul TA/Skripsi</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->karya }}</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-600">Terakhir Update</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $profil->updated_at }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar - Photo -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="p-6">
                            @if ($profil->gambar == null)
                                <img src="{{ url('wp-upload/kamera.png') }}" alt="Profile"
                                    class="w-full h-64 object-cover rounded-xl">
                            @else
                                <img src="{{ asset('uploads/' . $profil->gambar) }}" alt="Profile"
                                    class="w-full h-64 object-cover rounded-xl">
                            @endif
                            <a href="{{ url('home') }}"
                                class="mt-4 block w-full px-4 py-3 text-center bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all duration-300">
                                Ganti Foto
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sidebar - Filter -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 text-center mb-6">Program Studi</h3>
                            <div class="space-y-3">
                                @foreach ($jurusan as $data)
                                    <a href="{{ route('publik.anggota', $data->slug) }}"
                                        class="block w-full px-4 py-3 text-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-xl transition-all duration-300">
                                        {{ $data->uraian }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

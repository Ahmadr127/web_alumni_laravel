@extends('layouts/backend')
@section('title', 'Ubah Biodata')
@section('content-header')

    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <!-- Breadcrumbs or additional header content can be added here -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Ubah Biodata</h1>
                </div>
                <div>
                    <a href="{{ url('/profil') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fa fa-user-circle mr-2"></i> Lihat Profil Lengkap
                    </a>
                </div>
            </div>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fa fa-info-circle text-yellow-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Untuk mengisi data kemampuan, pendidikan, penghargaan, pengalaman kerja, dan pengalaman organisasi, silakan mengakses halaman <a href="{{ url('/profil') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">Profil Lengkap</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container mx-auto">
            <form class="flex flex-wrap" method="POST" action="{{ route('users.update', Auth::user()->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="w-full md:w-1/2 p-4">
                    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-800">BIODATA</h3>
                        </div>
                        <div class="p-8">
                            <div class="space-y-4">
                                <div class="text-center mb-4">
                                    @if (Auth::user()->gambar == null)
                                        <img class="w-24 h-24 rounded-full mx-auto" src="{{ url('wp-upload/admin.png') }}"
                                            alt="Foto Profil">
                                    @else
                                        <img class="w-24 h-24 rounded-full mx-auto"
                                            src="{{ asset('uploads/' . Auth::user()->gambar) }}" alt="Foto Profil">
                                    @endif
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/jpg"
                                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        <p class="mt-1 text-xs text-gray-500">Format: JPG, JPEG, PNG. Maks 5MB.</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">NIM</label>
                                    <input type="text" name="nim" value="{{ Auth::user()->nim }}"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out"
                                        placeholder="NIM ex : 201522009">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ Auth::user()->name }}"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out"
                                        placeholder="Nama Lengkap">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Aktif</label>
                                    <input type="email" name="email" value="{{ Auth::user()->email }}"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out"
                                        placeholder="Email Aktif">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">HandPhone</label>
                                    <input type="text" name="handphone" value="{{ Auth::user()->handphone }}"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out"
                                        placeholder="Hp">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" value="{{ Auth::user()->tanggal_lahir }}"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" value="{{ Auth::user()->tempat_lahir }}"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out"
                                        placeholder="Tempat Lahir">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                    <textarea name="alamat" rows="4" placeholder="Alamat"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out resize-none">{{ Auth::user()->alamat }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/2 p-4">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-800">Form Alumni</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Prodi</label>
                                    <select name="prodi"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        bg-white transition duration-150 ease-in-out">
                                        @foreach ($jurusan as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == Auth::user()->kode_prodi ? 'selected' : '' }}>
                                                {{ $item->uraian }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Lulus</label>
                                    <input type="text" name="tahun_lulus" placeholder="Tahun Lulus Contoh : 2020"
                                        value="{{ Auth::user()->tahun_lulus }}" maxlength="4"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                                    <select name="jenis_kelamin"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        bg-white transition duration-150 ease-in-out">
                                        <option value="Laki-Laki"
                                            {{ Auth::user()->jenis_kelamin == 'Laki-Laki' ? 'selected' : '' }}>Laki - Laki
                                        </option>
                                        <option value="Perempuan"
                                            {{ Auth::user()->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Agama</label>
                                    <select name="agama"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        bg-white transition duration-150 ease-in-out">
                                        <option value="Islam" {{ Auth::user()->agama == 'Islam' ? 'selected' : '' }}>Islam
                                        </option>
                                        <option value="Protestan"
                                            {{ Auth::user()->agama == 'Protestan' ? 'selected' : '' }}>Protestan</option>
                                        <option value="Katolik" {{ Auth::user()->agama == 'Katolik' ? 'selected' : '' }}>
                                            Katolik</option>
                                        <option value="Hindu" {{ Auth::user()->agama == 'Hindu' ? 'selected' : '' }}>Hindu
                                        </option>
                                        <option value="Buddha" {{ Auth::user()->agama == 'Buddha' ? 'selected' : '' }}>
                                            Buddha</option>
                                        <option value="Khonghucu"
                                            {{ Auth::user()->agama == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Penelitian</label>
                                    <textarea
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        placeholder-gray-400 transition duration-150 ease-in-out resize-none"
                                        name="karya" rows="2" placeholder="Judul Tugas Akhir / KTI">{{ Auth::user()->karya }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Status User</label>
                                    <select name="level"
                                        class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm 
                                        focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                        bg-white transition duration-150 ease-in-out">
                                        <option value="Tidak Aktif"
                                            {{ Auth::user()->level == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif
                                        </option>
                                        <option value="Alumni" {{ Auth::user()->level == 'Alumni' ? 'selected' : '' }}>
                                            Alumni</option>
                                        <option value="Dosen" {{ Auth::user()->level == 'Dosen' ? 'selected' : '' }}>Dosen
                                        </option>
                                        <option value="Admin" {{ Auth::user()->level == 'Admin' ? 'selected' : '' }}>
                                            Administrator</option>
                                    </select>
                                </div>
                                <div class="mt-8 flex justify-end space-x-4">
                                    <a href="{{ url('/home') }}"
                                        class="px-6 py-3 text-sm font-medium text-gray-700 hover:text-gray-500 
                                        transition duration-150 ease-in-out">
                                        Batal
                                    </a>
                                    <a href="{{ url('/profil') }}"
                                        class="px-6 py-3 text-sm font-medium text-white bg-green-500 rounded-lg
                                        hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 
                                        focus:ring-offset-2 transition duration-150 ease-in-out">
                                        <i class="fa fa-user-circle mr-1"></i> Profil Lengkap
                                    </a>
                                    <button type="reset"
                                        class="px-6 py-3 text-sm font-medium text-white bg-yellow-500 rounded-lg
                                        hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 
                                        focus:ring-offset-2 transition duration-150 ease-in-out">
                                        Reset
                                    </button>
                                    <button type="submit"
                                        class="px-6 py-3 text-sm font-medium text-white bg-blue-600 rounded-lg
                                        hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 
                                        focus:ring-offset-2 transition duration-150 ease-in-out">
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection

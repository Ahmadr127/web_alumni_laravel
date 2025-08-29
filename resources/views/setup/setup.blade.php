@extends('layouts/backend')
@section('title', 'Master Edit Setup')
@section('content-header')

    <div class="container mx-auto px-4 py-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Profil Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-primary px-6 py-4">
                    <h3 class="text-white text-lg font-medium">PROFIL</h3>
                </div>

                <form action="{{ route('setup.update', $setup->id) }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-4">
                        <!-- Nama Perusahaan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Perusahaan / Instansi
                            </label>
                            <input type="text" name="nama" value="{{ $setup->nama }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <!-- Map Coordinates -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Map Lat</label>
                                <input type="text" name="titik_awal" value="{{ $setup->lat }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Map Lng</label>
                                <input type="text" name="titik_akhir" value="{{ $setup->lng }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            </div>
                        </div>

                        <!-- Alamat & Survei -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                <textarea name="alamat"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">{{ $setup->alamat }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Link Survei</label>
                                <textarea name="survei"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">{{ $setup->survei }}</textarea>
                            </div>
                        </div>

                        <!-- Logo Upload -->
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <label
                                    class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-primary-dark">
                                    <span class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                                        <i class="fa fa-picture-o mr-2"></i>Pilih Logo
                                    </span>
                                    <input type="file" name="gambar" class="sr-only">
                                </label>
                                <div class="flex-shrink-0">
                                    @if ($setup->gambar == null)
                                        <img src="{{ url('wp-upload/admin.png') }}" alt="Logo"
                                            class="h-16 w-16 object-cover rounded-lg">
                                    @else
                                        <img src="{{ asset('uploads/' . $setup->gambar) }}" alt="Logo"
                                            class="h-16 w-16 object-cover rounded-lg">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
            </div>

            <!-- Media Sosial Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-primary px-6 py-4">
                    <h3 class="text-white text-lg font-medium">MEDIA SOSIAL</h3>
                </div>

                <div class="p-6 space-y-4">
                    <!-- Social Media Links -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                            <input type="text" name="facebook" value="{{ $setup->facebook }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                            <input type="text" name="instagram" value="{{ $setup->instagram }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Youtube</label>
                            <input type="text" name="youtube" value="{{ $setup->youtube }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">HandPhone</label>
                            <input type="text" name="handphone" value="{{ $setup->handphone }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $setup->email }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Temp File/Gambar</label>
                            <input type="text" name="temp" value="{{ $setup->temp }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Slide</label>
                            <select name="slide"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                <option value="Video" {{ $setup->slide == 'Video' ? 'selected' : '' }}>Video</option>
                                <option value="Slide" {{ $setup->slide == 'Slide' ? 'selected' : '' }}>Slide</option>
                            </select>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4 mt-6">
                        <a href="{{ url('/home') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                            <i class="fa fa-reply mr-2"></i>
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                            <i class="fa fa-send mr-2"></i>
                            Simpan
                        </button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>

@endsection

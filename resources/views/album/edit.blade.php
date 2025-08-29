@extends('layouts/backend')
@section('title', 'Form Edit Album')
@section('content-header')
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-semibold text-gray-800">Edit Album</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ url('/home') }}" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Edit Album</li>
                </ol>
            </nav>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Form Card -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-lg shadow-lg">
                    <div class="border-b border-gray-200 px-8 py-5">
                        <h3 class="text-xl font-semibold text-gray-900">Form Edit Album</h3>
                    </div>

                    <form action="{{ route('album.update', $album->id) }}" method="POST" enctype="multipart/form-data"
                        class="p-8">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">
                            <!-- Keterangan Album -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Keterangan Album</label>
                                <input type="text" name="keterangan" value="{{ $album->uraian }}"
                                    class="w-full h-12 px-4 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                    placeholder="Masukkan keterangan album...">
                            </div>

                            <!-- Album -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Album</label>
                                <select name="album"
                                    class="w-full h-12 px-4 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    @foreach ($kelompok as $item)
                                        <option value={{ $item->id }}
                                            {{ $item->id == $album->kode_album ? 'selected' : '' }}>
                                            {{ $item->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pilih Gambar -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Pilih Gambar</label>
                                <input type="file" name="gambar"
                                    class="w-full px-4 py-3 text-base border border-gray-300 rounded-lg file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors">
                            </div>

                            <!-- Preview Gambar -->
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Preview Gambar</label>
                                <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                                    @if ($album->gambar == null)
                                        <img alt="Gambar" class="w-80 h-52 object-cover rounded-lg"
                                            src="{{ url('wp-upload/admin.png') }}">
                                    @else
                                        <img alt="Gambar" class="w-80 h-52 object-cover rounded-lg"
                                            src="{{ asset('uploads/') }}/{{ $album->gambar }}">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end space-x-4">
                            <a href="{{ url('/album') }}"
                                class="px-6 py-3 text-base font-medium text-gray-700 hover:text-gray-900 transition-colors">
                                <i class="fa fa-reply mr-2"></i> Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white text-base font-medium rounded-lg transition-colors">
                                <i class="fa fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-span-12 lg:col-span-4">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Informasi</h4>
                    <div class="text-gray-600 space-y-4">
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Anda dapat mengubah keterangan dan kategori album</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Upload gambar baru untuk mengganti gambar yang ada</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Pastikan gambar yang diunggah sesuai dengan ketentuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

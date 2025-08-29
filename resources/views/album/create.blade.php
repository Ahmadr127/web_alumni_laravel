@extends('layouts/backend')
@section('title', 'Form Album')
@section('content-header')
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-semibold text-gray-800">Tambah Album</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ url('/home') }}" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Tambah Album</li>
                </ol>
            </nav>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Form Card -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-lg shadow-lg">
                    <div class="border-b border-gray-200 px-8 py-5">
                        <h3 class="text-xl font-semibold text-gray-900">Form Album</h3>
                    </div>

                    <form method="post" action="{{ url('/album') }}" enctype="multipart/form-data" class="p-8">
                        @csrf
                        <div class="space-y-6">
                            <!-- Pilih Album -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Pilih Album</label>
                                <select name="album"
                                    class="w-full h-12 px-4 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    @foreach ($kategori as $item)
                                        <option value={{ $item->id }}>{{ $item->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Keterangan Album -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Keterangan Album</label>
                                <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                                    class="w-full h-12 px-4 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                    placeholder="Masukkan keterangan album...">
                            </div>

                            <!-- Photo Album -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Photo Album</label>
                                <input type="file" name="files[]" multiple=""
                                    class="w-full px-4 py-3 text-base border border-gray-300 rounded-lg file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors">
                                <p class="mt-3 text-sm text-gray-500"># Ukuran File: Max 2 MB, Type: jpg, png, gif</p>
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
                            <p>Pilih kategori album yang sesuai</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Berikan keterangan yang jelas untuk album</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Pastikan foto yang diunggah sesuai dengan ketentuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

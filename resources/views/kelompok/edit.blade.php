@extends('layouts/backend')
@section('title', 'Kategori Edit Album')
@section('content-header')

    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Kategori Album</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ url('/home') }}" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Album</li>
                </ol>
            </nav>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Form Card - Spans 8 columns -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-lg shadow-lg">
                    <div class="border-b border-gray-200 px-6 py-4 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Form Edit Album</h3>
                    </div>

                    <form action="{{ route('kelompok.update', $kelompok->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="p-6 space-y-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Nama Album</label>
                                <input type="text" name="uraian" value="{{ $kelompok->nama_kategori }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Nama Album">
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-start space-x-4">
                            <a href="{{ url('/kelompok') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                                <i class="fa fa-reply mr-2"></i> Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                                <i class="fa fa-save mr-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar - Spans 4 columns -->
            <div class="col-span-12 lg:col-span-4">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Informasi</h4>
                    <div class="text-gray-600 space-y-3">
                        <p>• Pastikan nama album bersifat unik</p>
                        <p>• Nama album akan digunakan sebagai kategori untuk mengelompokkan foto</p>
                        <p>• Perubahan nama album akan mempengaruhi kategori foto yang terkait</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

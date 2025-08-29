@extends('layouts/backend')
@section('title', 'Master Kategori Album')
@section('content-header')
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Tambah Master Album</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ url('/home') }}" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Kategori</li>
                </ol>
            </nav>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Form Card -->
            <div class="col-span-12 lg:col-span-8">
                <div class="bg-white rounded-lg shadow-lg">
                    <div class="border-b border-gray-200 px-8 py-5 bg-gray-50">
                        <h3 class="text-lg font-medium text-gray-900">Form Kategori Album</h3>
                    </div>

                    <form action="{{ url('/kelompok') }}" method="POST">
                        @csrf

                        <div class="p-8">
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Nama Album</label>
                                <input type="text" name="uraian" value="{{ old('uraian') }}"
                                    class="w-full px-4 h-11 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                    placeholder="Masukkan nama album...">
                            </div>
                        </div>

                        <div class="px-8 py-5 bg-gray-50 border-t border-gray-200 flex justify-start space-x-4">
                            <a href="{{ url('/kelompok') }}"
                                class="inline-flex items-center px-5 py-2.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                                <i class="fa fa-reply mr-2"></i> Batal
                            </a>
                            <button type="reset"
                                class="inline-flex items-center px-5 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                                <i class="fa fa-refresh mr-2"></i> Reset
                            </button>
                            <button type="submit"
                                class="inline-flex items-center px-5 py-2.5 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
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
                            <p>Pastikan nama album bersifat unik dan mudah dikenali</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Nama album akan digunakan sebagai kategori untuk mengelompokkan foto</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <span class="text-blue-500">•</span>
                            <p>Setelah dibuat, album dapat digunakan untuk mengorganisir foto-foto</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

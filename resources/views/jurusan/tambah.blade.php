    @extends('layouts/backend')
    @section('title', 'Tambah Jurusan')
    @section('content-header')
        <section class="content-header">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Tambah Jurusan</h3>
                    <ol class="flex items-center space-x-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-blue-600">Home</a></li>
                        <li class="text-gray-400">/</li>
                        <li>Tambah Jurusan</li>
                    </ol>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container mx-auto px-4">
                <!-- Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Form Section -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-md overflow-hidden">
                            <!-- Card Header -->
                            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                                <h3 class="text-lg font-semibold text-white flex items-center">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Form Tambah Jurusan
                                </h3>
                            </div>

                            <!-- Form -->
                            <form action="{{ url('/jurusan') }}" method="POST" class="p-6">
                                @csrf
                                <div class="space-y-6">
                                    <!-- Nama Jurusan Input -->
                                    <div>
                                        <label for="uraian" class="block text-sm font-medium text-gray-700 mb-1">
                                            Nama Jurusan
                                        </label>
                                        <div class="relative">
                                            <input type="text" name="uraian" id="uraian" value="{{ old('uraian') }}"
                                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 text-gray-900 text-base"
                                                placeholder="Misal: Komputerisasi Akuntansi">
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                                <i class="fas fa-graduation-cap text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('uraian')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Divider -->
                                    <div class="border-t border-gray-200 my-6"></div>

                                    <!-- Action Buttons -->
                                    <div class="flex justify-end space-x-3">
                                        <a href="{{ url('/jurusan') }}"
                                            class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition duration-200">
                                            <i class="fas fa-reply mr-2"></i>
                                            Batal
                                        </a>
                                        <button type="reset"
                                            class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition duration-200">
                                            <i class="fas fa-refresh mr-2"></i>
                                            Reset
                                        </button>
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition duration-200">
                                            <i class="fas fa-save mr-2"></i>
                                            Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Side Information Section -->
                    <div class="lg:col-span-1">
                        <!-- Help Card -->
                        <div class="bg-white rounded-xl shadow-md overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                                <h3 class="text-lg font-semibold text-white flex items-center">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Panduan Pengisian
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle text-green-500 mt-1"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-600">
                                                Masukkan nama jurusan dengan lengkap dan jelas.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-exclamation-circle text-yellow-500 mt-1"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-600">
                                                Pastikan nama jurusan belum terdaftar sebelumnya.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-lightbulb text-blue-500 mt-1"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-600">
                                                Contoh: Komputerisasi Akuntansi, Teknik Informatika, dll.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-6 bg-white rounded-xl shadow-md overflow-hidden">
                            <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
                                <h3 class="text-lg font-semibold text-white flex items-center">
                                    <i class="fas fa-bolt mr-2"></i>
                                    Aksi Cepat
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3">
                                    <a href="{{ url('/jurusan') }}"
                                        class="flex items-center text-sm text-gray-600 hover:text-blue-600 transition-colors">
                                        <i class="fas fa-list-ul mr-2"></i>
                                        Lihat Daftar Jurusan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endsection

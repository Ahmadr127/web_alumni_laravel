@extends('layouts/backend')
@section('title', 'Form Slide')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Tambah Slide</h3>
                <ol class="flex items-center space-x-2 text-sm text-gray-600">
                    <li><a href="#" class="hover:text-blue-600">Home</a></li>
                    <li class="text-gray-400">/</li>
                    <li>Tambah Slide</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Form Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <!-- Card Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Form Slide
                        </h3>
                    </div>

                    <!-- Form -->
                    <form action="{{ url('/slide') }}" method="POST" enctype="multipart/form-data" class="p-6">
                        @csrf
                        <div class="space-y-6">
                            <!-- Judul Slide -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Slide</label>
                                <input type="text" name="judul" value="{{ old('judul') }}"
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan judul slide">
                            </div>

                            <!-- Link -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Link</label>
                                <input type="text" name="link" value="{{ old('link') }}"
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan link slide">
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                <input type="text" name="deskripsi" value="{{ old('deskripsi') }}"
                                    class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan deskripsi slide">
                            </div>

                            <!-- Upload Gambar -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>
                                <div class="mt-1 flex items-center space-x-4">
                                    <label
                                        class="flex items-center px-4 py-2 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-image mr-2 text-gray-500"></i>
                                        <span class="text-sm text-gray-600">Pilih Gambar</span>
                                        <input type="file" name="gambar" class="hidden" accept="image/*">
                                    </label>
                                    <div class="text-xs text-gray-500">
                                        <p>Max. 2 Mb</p>
                                        <p>Type File: jpg, png</p>
                                        <p>Width: 1600 pixels</p>
                                        <p>Height: 900 pixels</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="border-t border-gray-200 my-6"></div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3">
                                <a href="{{ url('/slide') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                                    <i class="fas fa-reply mr-2"></i>
                                    Batal
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                                    <i class="fas fa-save mr-2"></i>
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Preview Section -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <i class="fas fa-eye mr-2"></i>
                            Live Preview
                        </h3>
                    </div>

                    <div class="p-6">
                        <div class="relative rounded-lg overflow-hidden">
                            <!-- Preview untuk gambar yang akan diupload -->
                            <div id="imagePreview"
                                class="hidden w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg">
                                <img src="#" class="w-full h-64 object-cover rounded-lg" alt="Preview">
                            </div>

                            <!-- Carousel untuk gambar yang sudah ada -->
                            <div class="carousel-container">
                                @if ($slide->isNotEmpty())
                                    <div class="carousel-inner">
                                        @foreach ($slide as $data)
                                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                                <img src="{{ url('sistem/public/uploads/' . $data->gambar) }}"
                                                    class="w-full h-64 object-cover rounded-lg" alt="Slide"
                                                    onerror="this.src='{{ url('wp-upload/admin.png') }}'">
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg">
                                        <p class="text-gray-500">Belum ada slide yang ditambahkan</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Navigation Buttons -->
                            @if ($slide->count() > 1)
                                <button type="button" id="prevButton"
                                    class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 p-2 rounded-r hover:bg-opacity-75 transition-all">
                                    <i class="fas fa-chevron-left text-white"></i>
                                </button>
                                <button type="button" id="nextButton"
                                    class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 p-2 rounded-l hover:bg-opacity-75 transition-all">
                                    <i class="fas fa-chevron-right text-white"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File Input Preview
            const fileInput = document.querySelector('input[type="file"]');
            const imagePreview = document.getElementById('imagePreview');
            const previewImg = imagePreview.querySelector('img');
            const carouselContainer = document.querySelector('.carousel-container');

            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                        carouselContainer.classList.add('hidden');
                    }

                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Carousel functionality
            const items = document.querySelectorAll('.carousel-item');
            const prevButton = document.getElementById('prevButton');
            const nextButton = document.getElementById('nextButton');
            let currentIndex = 0;

            function showSlide(index) {
                items.forEach(item => item.classList.remove('active'));
                items[index].classList.add('active');
            }

            if (prevButton && nextButton) {
                prevButton.addEventListener('click', () => {
                    currentIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
                    showSlide(currentIndex);
                });

                nextButton.addEventListener('click', () => {
                    currentIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
                    showSlide(currentIndex);
                });
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        .carousel-item {
            display: none;
        }

        .carousel-item.active {
            display: block;
        }
    </style>
@endpush

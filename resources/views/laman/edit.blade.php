@extends('layouts/backend')
@section('title', 'Form Laman')
@section('content-header')

    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Edit Page</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Page</li>
                </ol>
            </nav>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-primary px-6 py-4">
                <h3 class="text-white text-lg font-medium">FORM EDIT PAGE</h3>
            </div>

            <form action="{{ route('laman.update', $laman->id) }}" enctype="multipart/form-data" method="POST"
                class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Title Page -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Title Page
                    </label>
                    <input type="text" name="judul" value="{{ $laman->judul }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                        placeholder="Title Page">
                </div>

                <!-- Content Editor -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Konten / Isi Template
                    </label>
                    <div class="mt-1">
                        <textarea id="summernote" name="konten" class="w-full rounded-lg">{!! $laman->konten !!}</textarea>
                    </div>
                </div>

                <!-- Publication Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Publikasi
                    </label>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="On" {{ $laman->status == 'On' ? 'selected' : '' }}>On</option>
                        <option value="Off" {{ $laman->status == 'Off' ? 'selected' : '' }}>Off</option>
                    </select>
                </div>

                <!-- Image Upload -->
                <div class="space-y-4">
                    <label class="block text-sm font-medium text-gray-700">
                        Gambar
                    </label>
                    <div class="flex items-center space-x-4">
                        <label
                            class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-primary-dark">
                            <span
                                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                                <i class="fa fa-picture-o mr-2"></i>
                                Pilih Gambar
                            </span>
                            <input type="file" name="gambar" class="sr-only">
                        </label>

                        <!-- Preview Image -->
                        <div class="flex-shrink-0">
                            @if ($laman->gambar == null)
                                <img src="{{ url('wp-upload/admin.png') }}" alt="Preview"
                                    class="h-24 w-24 object-cover rounded-lg">
                            @else
                                <img src="{{ url('uploads/' . $laman->gambar) }}" alt="Preview"
                                    class="h-24 w-24 object-cover rounded-lg">
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ url('/laman') }}"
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
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Inisialisasi Summernote jika diperlukan
            if ($('#summernote').length) {
                $('#summernote').summernote({
                    placeholder: 'Ketik disini...',
                    height: 400,
                    callbacks: {
                        onImageUpload: function(files) {
                            // Handle image upload jika diperlukan
                            for (let i = 0; i < files.length; i++) {
                                // Upload logic here
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush

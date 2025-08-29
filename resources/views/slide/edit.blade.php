@extends('layouts/backend')
@section('title', 'Form Edit Slide')
@section('content-header')

    <div class="container mx-auto px-4 py-6">
        <!-- Breadcrumb -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Edit Slide</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Slide</li>
                </ol>
            </nav>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-white text-lg font-medium">FORM EDIT SLIDE</h3>
            </div>

            <form action="{{ route('slide.update', $slide->id) }}" enctype="multipart/form-data" method="POST"
                class="p-6">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                        <input type="text" name="judul" value="{{ $slide->uraian }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Judul / Topik">
                    </div>

                    <!-- Link -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link</label>
                        <input type="text" name="link" value="{{ $slide->link }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Link Slide">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <input type="text" name="deskripsi" value="{{ $slide->deskripsi }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Deskripsi Slide">
                    </div>

                    <!-- File Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
                        <div class="mt-1 flex items-center">
                            <label
                                class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500">
                                <span class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                                    <i class="fa fa-picture-o mr-2"></i>Pilih Gambar
                                </span>
                                <input type="file" name="gambar" class="sr-only">
                            </label>
                        </div>
                    </div>

                    <!-- Preview Image -->
                    <div class="mt-4">
                        @if ($slide->gambar == null)
                            <img alt="Gambar" class="w-60 h-40 object-cover rounded-lg"
                                src="{{ url('wp-upload/admin.png') }}">
                        @else
                            <img alt="Gambar" class="w-60 h-40 object-cover rounded-lg"
                                src="{{ url('storage/' . $slide->gambar) }}">
                        @endif
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4 mt-8">
                    <a href="{{ url('/slide') }}"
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

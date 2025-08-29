@extends('layouts/backend')
@section('title', 'Form berita')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Form Kegiatan / News</h3>
                <ol class="flex space-x-2 text-sm text-gray-600">
                    <li><a href="#" class="hover:text-blue-600">Home</a></li>
                    <li class="text-gray-400">/</li>
                    <li>Kegiatan / News</li>
                </ol>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container mx-auto px-4">
            <div class="bg-white shadow-lg rounded-lg">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h3 class="text-lg font-semibold">FORM KEGIATAN / NEWS</h3>
                </div>

                <form action="{{ url('/berita') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <div class="space-y-6">
                        <!-- Judul -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                            <input type="text" name="judul" value="{{ old('judul') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Judul / Topik">
                        </div>

                        <!-- Konten dengan CKEditor -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konten</label>
                            <textarea name="konten" id="editor" class="w-full" rows="10">{{ old('konten') }}</textarea>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select name="kode_kategori"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 bg-white">
                                @foreach ($kategori as $item)
                                    <option value={{ $item->id }}>{{ $item->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Publikasi -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Publikasi</label>
                            <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                                <option value="Proses">Proses</option>
                            </select>
                        </div>

                        <!-- Upload Gambar -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>
                            <div class="flex items-center">
                                <label
                                    class="flex items-center px-4 py-2 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-100">
                                    <i class="fas fa-paperclip mr-2"></i>
                                    <span>Pilih File</span>
                                    <input type="file" name="gambar" class="hidden">
                                </label>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Max. 1 Mb</p>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-end space-x-2 mt-6">
                        <a href="{{ url('/berita') }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 inline-flex items-center transition-colors">
                            <i class="fa fa-reply mr-2"></i> Kembali
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 inline-flex items-center transition-colors">
                            <i class="fa fa-save mr-2"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            ClassicEditor
                .create(document.querySelector('#editor'), {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList',
                        'blockQuote', 'insertTable', 'mediaEmbed', '|', 'undo', 'redo'
                    ],
                    heading: {
                        options: [{
                                model: 'paragraph',
                                title: 'Paragraph',
                                class: 'ck-heading_paragraph'
                            },
                            {
                                model: 'heading1',
                                view: 'h1',
                                title: 'Heading 1',
                                class: 'ck-heading_heading1'
                            },
                            {
                                model: 'heading2',
                                view: 'h2',
                                title: 'Heading 2',
                                class: 'ck-heading_heading2'
                            }
                        ]
                    }
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endpush

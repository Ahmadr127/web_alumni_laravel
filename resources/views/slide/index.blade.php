@extends('layouts/backend')
@section('title', 'Daftar Slide')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Setting Slide</h3>
                <ol class="flex items-center space-x-2 text-sm text-gray-600">
                    <li><a href="#" class="hover:text-blue-600">Home</a></li>
                    <li class="text-gray-400">/</li>
                    <li>Slide</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <!-- Card Header -->
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white">
                    <a href="{{ route('slide.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Slide
                    </a>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Post
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Judul
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal Post
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($slide as $data)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($data->gambar == null)
                                            <img src="{{ url('wp-upload/admin.png') }}"
                                                class="h-10 w-10 rounded-full object-cover" alt="Default">
                                        @else
                                            <img src="{{ asset('uploads/slide/' . $data->gambar) }}"
                                                class="h-10 w-10 rounded-full object-cover" alt="Slide">
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $data->uraian }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $data->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <a href="{{ route('slide.edit', $data->id) }}"
                                            class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors duration-200">
                                            <i class="fas fa-pencil-alt mr-1.5"></i>
                                            Edit
                                        </a>
                                        <button type="button"
                                            class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 delete"
                                            kode-hapus="{{ $data->id }}" uraian="{{ $data->nama }}">
                                            <i class="fas fa-trash mr-1.5"></i>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                @if ($slide->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-image text-gray-400 text-5xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada data slide</p>
                        <a href="{{ route('slide.create') }}"
                            class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Slide Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $('.delete').click(function() {
            var kode = $(this).attr('kode-hapus');
            var uraian = $(this).attr('uraian');
            swal({
                title: "Konfirmasi Hapus",
                text: "Apakah Anda yakin ingin menghapus slide ini?",
                icon: "warning",
                buttons: {
                    cancel: {
                        text: "Batal",
                        value: null,
                        visible: true,
                        className: "bg-gray-600",
                    },
                    confirm: {
                        text: "Hapus",
                        value: true,
                        visible: true,
                        className: "bg-red-600",
                    }
                },
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    window.location = "slide/" + kode + "/delete";
                }
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Custom styles for SweetAlert */
        .swal-button--confirm {
            @apply bg-red-600 hover:bg-red-700;
        }

        .swal-button--cancel {
            @apply bg-gray-600 hover:bg-gray-700 text-white;
        }
    </style>
@endpush

@extends('layouts/backend')
@section('title', 'Master Kategori')
@section('content-header')
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-semibold text-gray-800">Kategori</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ url('/home') }}" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Kategori</li>
                </ol>
            </nav>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <a href="{{ route('kategori.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fa fa-plus mr-2"></i> Tambah
                </a>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uraian Kategori Kegiatan</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($kategori as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->nama_kategori }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('kategori.edit',$data->id) }}" 
                                       class="inline-flex items-center px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors mr-2">
                                        <i class="fas fa-pencil-alt mr-2"></i> Edit
                                    </a>
                                    <button class="inline-flex items-center px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors delete"
                                            kode-hapus="{{ $data->id }}">
                                        <i class="fa fa-trash mr-2"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $('.delete').click(function() {
        var kode = $(this).attr('kode-hapus');
        swal({
            title: "Konfirmasi Hapus",
            text: "Apakah Anda yakin ingin menghapus data kategori ini?",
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
        })
        .then((willDelete) => {
            if (willDelete) {
                window.location = "kategori/" + kode + "/delete";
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
      
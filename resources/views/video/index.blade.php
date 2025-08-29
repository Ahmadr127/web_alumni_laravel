@extends('layouts/backend')
@section('title', 'Master Video')
@section('content-header')
    <div class="container mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-semibold text-gray-800">Daftar Video</h1>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ url('/home') }}" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Video</li>
                </ol>
            </nav>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <a href="{{ route('daftar-video.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fa fa-plus mr-2"></i> Tambah Video
                </a>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Uraian</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($video as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->uraian }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->link }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('daftar-video.edit', $data->id) }}"
                                        class="inline-flex items-center px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors mr-2">
                                        <i class="fas fa-pencil-alt mr-2"></i> Edit
                                    </a>
                                    <button
                                        class="inline-flex items-center px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors delete"
                                        kode-hapus="{{ $data->id }}" uraian="{{ $data->nama_video }}">
                                        <i class="fa fa-trash mr-2"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination dengan Tailwind -->
        @if ($video->hasPages())
            <div class="mt-6 px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="flex-1 flex justify-between sm:hidden">
                    @if ($video->onFirstPage())
                        <span
                            class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                            Previous
                        </span>
                    @else
                        <a href="{{ $video->previousPageUrl() }}"
                            class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Previous
                        </a>
                    @endif

                    @if ($video->hasMorePages())
                        <a href="{{ $video->nextPageUrl() }}"
                            class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Next
                        </a>
                    @else
                        <span
                            class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                            Next
                        </span>
                    @endif
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing
                            <span class="font-medium">{{ $video->firstItem() }}</span>
                            to
                            <span class="font-medium">{{ $video->lastItem() }}</span>
                            of
                            <span class="font-medium">{{ $video->total() }}</span>
                            results
                        </p>
                    </div>
                    <div>
                        {{ $video->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('footer')
    @push('scripts')
    <script>
        $('.delete').click(function() {
            var kode = $(this).attr('kode-hapus');
            swal({
                title: "Konfirmasi Hapus",
                text: "Apakah Anda yakin ingin menghapus video ini?",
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
                    window.location = "daftar-video/" + kode + "/delete";
                }
            });
        });
    </script>
    @endpush

    @push('styles')
    <style>
        .swal-button--confirm {
            @apply bg-red-600 hover:bg-red-700;
        }
        .swal-button--cancel {
            @apply bg-gray-600 hover:bg-gray-700 text-white;
        }
    </style>
    @endpush
@stop

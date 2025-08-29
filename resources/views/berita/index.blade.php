@extends('layouts/backend')
@section('title', 'Master Posting')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold">Blog/ Berita</h4>
                <ol class="flex space-x-2 text-sm text-gray-600">
                    <li><a href="{{ url('/') }}" class="hover:underline">Home</a></li>
                    <li>Berita</li>
                </ol>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <a href="{{ route('berita.create') }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Tambah</a>
                <form action="{{ url('/berita') }}" method="GET" class="flex space-x-2">
                    @csrf
                    <input type="text" name="cari" placeholder="Cari Judul Page"
                        class="border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Cari</button>
                    <a href="{{ url('/berita') }}"
                        class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Refresh</a>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                            <th class="py-2 px-4">#</th>
                            <th class="py-2 px-4">POST</th>
                            <th class="py-2 px-4">JUDUL</th>
                            <th class="py-2 px-4">KATEGORI</th>
                            <th class="py-2 px-4">STATUS</th>
                            <th class="py-2 px-4">TANGGAL</th>
                            <th class="py-2 px-4 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($berita as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4">{{ $loop->iteration }}</td>
                                <td class="py-2 px-4">
                                    <img src="{{ $data->gambar ? asset('uploads/' . $data->gambar) : asset('wp-upload/admin.png') }}"
                                        class="w-10 h-10 rounded-full">
                                </td>
                                <td class="py-2 px-4">{{ $data->judul }}</td>
                                <td class="py-2 px-4">{{ $data->kategori->nama_kategori ?? 'Tidak Ada Kategori' }}</td>
                                <td class="py-2 px-4">{{ $data->status }}</td>
                                <td class="py-2 px-4">{{ $data->created_at->format('d M Y') }}</td>
                                <td class="py-2 px-4">
                                    <div class="flex justify-center space-x-2">
                                        <a class="bg-green-500 text-white px-3 py-1.5 rounded-md hover:bg-green-600 inline-flex items-center text-sm"
                                            href="{{ route('berita.edit', $data->id) }}">
                                            <i class="fas fa-pencil-alt mr-1"></i> Edit
                                        </a>
                                        <button class="bg-red-500 text-white px-3 py-1.5 rounded-md hover:bg-red-600 inline-flex items-center text-sm delete"
                                            kode-hapus="{{ $data->id }}" uraian="{{ $data->judul }}">
                                            <i class="fa fa-trash mr-1"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $berita->links() }}
    </section>

@endsection

@section('footer')
    @push('scripts')
    <script>
        $('.delete').click(function() {
            var kode = $(this).attr('kode-hapus');
            swal({
                title: "Konfirmasi Hapus",
                text: "Apakah Anda yakin ingin menghapus berita ini?",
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
                        window.location = "berita/" + kode + "/delete";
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
@endsection

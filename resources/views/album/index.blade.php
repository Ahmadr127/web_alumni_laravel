@extends('layouts/backend')
@section('title', 'Daftar Album')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold">Kumpulan Galeri</h4>
                <ol class="flex space-x-2 text-sm text-gray-600">
                    <li><a href="#" class="hover:underline">Home</a></li>
                    <li>Album</li>
                </ol>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <a href="{{ route('album.create') }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Tambah</a>
                <form action="{{ url('/album') }}" method="GET" class="flex space-x-2">
                    @csrf
                    <input type="text" name="cari" placeholder="Cari Keterangan Album"
                        class="border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Cari</button>
                    <button type="submit"
                        class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Refresh</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    @if (Session::has('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                            role="alert">
                            {{ Session::get('success') }}
                            @php
                                Session::forget('success');
                            @endphp
                        </div>
                    @endif
                    <thead>
                        <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                            <th class="py-2 px-4">#</th>
                            <th class="py-2 px-4">IMG</th>
                            <th class="py-2 px-4">KETERANGAN</th>
                            <th class="py-2 px-4">ALBUM</th>
                            <th class="py-2 px-4">TANGGAL</th>
                            <th class="py-2 px-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($album as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4">{{ $loop->iteration }}</td>
                                <td class="py-2 px-4">
                                    @if ($data->gambar == null)
                                        <img src="{{ url('wp-upload/admin.png') }}" class="w-10 h-10 rounded-full">
                                    @else
                                        <img src="{{ asset('uploads/') }}/{{ $data->gambar }}"
                                            class="w-10 h-10 rounded-full">
                                    @endif
                                </td>
                                <td class="py-2 px-4">{{ $data->uraian }}</td>
                                <td class="py-2 px-4">{{ $data->kelompok->nama_kategori }}</td>
                                <td class="py-2 px-4">{{ $data->created_at }}</td>
                                <td class="py-2 px-4">
                                    <a class="bg-green-500 text-white px-2 py-1 rounded-md hover:bg-green-600"
                                        href="{{ route('album.edit', $data->id) }}"><i class="fas fa-pencil-alt"></i></a>
                                    <button class="bg-red-500 text-white px-2 py-1 rounded-md hover:bg-red-600 delete"
                                        kode-hapus="{{ $data->id }}"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $album->links() }}
    </section>
    <br>
@endsection

@push('scripts')
<script>
    $('.delete').click(function() {
        var kode = $(this).attr('kode-hapus');
        swal({
            title: "Konfirmasi Hapus",
            text: "Apakah Anda yakin ingin menghapus album ini?",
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
                window.location = "album/" + kode + "/delete";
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

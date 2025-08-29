    @extends('layouts/backend')
    @section('title', 'Daftar User')
    @section('content-header')
        <section class="content-header">
            <div class="container mx-auto">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Data Alumni dan Dosen</h3>
                    <ol class="flex space-x-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:underline">Home</a></li>
                        <li>Alumni</li>
                    </ol>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <a href="{{ route('user.create') }}"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Tambah User</a>
                    <div class="flex space-x-2">
                        <button type="button" class="text-gray-500 hover:text-gray-700" data-card-widget="collapse"
                            data-toggle="tooltip" title="Collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="text-gray-500 hover:text-gray-700" data-card-widget="remove"
                            data-toggle="tooltip" title="Remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                                <th class="py-2 px-4">#</th>
                                <th class="py-2 px-4">IMG</th>
                                <th class="py-2 px-4">NIM</th>
                                <th class="py-2 px-4">NAMA</th>
                                <th class="py-2 px-4">STATUS</th>
                                <th class="py-2 px-4">EMAIL</th>
                                <th class="py-2 px-4">HANDPHONE</th>
                                <th class="py-2 px-4">JK</th>
                                <th class="py-2 px-4">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $data)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-2 px-4">{{ $loop->iteration }}</td>
                                    <td class="py-2 px-4">
                                        <img src="{{ $data->gambar ? asset('uploads/' . $data->gambar) : url('wp-upload/admin.png') }}"
                                            class="w-10 h-10 rounded-full">
                                    </td>
                                    <td class="py-2 px-4"><a href="{{ url('/show_user') }}/{{ $data->id }}"
                                            class="text-blue-500 hover:underline">{{ $data->nim }}</a></td>
                                    <td class="py-2 px-4">{{ $data->name }}</td>
                                    <td class="py-2 px-4">{{ $data->level }}</td>
                                    <td class="py-2 px-4">{{ $data->email }}</td>
                                    <td class="py-2 px-4">{{ $data->handphone }}</td>
                                    <td class="py-2 px-4">{{ $data->jenis_kelamin }}</td>
                                    <td class="py-2 px-4">
                                        <div class="flex flex-wrap gap-1">
                                            <a class="bg-green-500 text-white px-2 py-1 rounded-md hover:bg-green-600 inline-flex items-center text-sm"
                                                href="{{ route('user.edit', $data->id) }}">
                                                <i class="fas fa-pencil-alt mr-1"></i> Edit
                                            </a>
                                            <button class="bg-red-500 text-white px-2 py-1 rounded-md hover:bg-red-600 inline-flex items-center text-sm delete"
                                                kode-hapus="{{ $data->id }}" uraian="{{ $data->name }}">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $user->links() }}
        </section>
        <br>
    @endsection
    @section('footer')
        @push('scripts')
        <script>
            $('.delete').click(function() {
                var kode = $(this).attr('kode-hapus');
                swal({
                    title: "Konfirmasi Hapus",
                    text: "Apakah Anda yakin ingin menghapus data user ini?",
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
                            window.location = "user/" + kode + "/delete";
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

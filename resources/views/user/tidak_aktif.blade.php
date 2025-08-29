@extends('layouts/backend')
@section('title', 'Daftar Pengguna Tidak Aktif')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <!-- Additional header content can be added here -->
                </div>
                <div>
                    <ol class="flex space-x-2 text-sm text-gray-600">
                        <li><a href="{{ url('/home') }}" class="hover:underline">Home</a></li>
                        <li class="text-gray-500">/ Tidak Aktif</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="bg-blue-500 text-white p-4 flex justify-between items-center">
                <h4 class="text-lg font-semibold">Daftar Pengguna Tidak Aktif</h4>
                <div class="flex space-x-2">
                    <button type="button" class="text-white hover:text-gray-200" data-card-widget="collapse"
                        data-toggle="tooltip" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="text-white hover:text-gray-200" data-card-widget="remove"
                        data-toggle="tooltip" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="p-4">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                            <th class="py-2 px-4">#</th>
                            <th class="py-2 px-4">IMG</th>
                            <th class="py-2 px-4">NIM / NIDN</th>
                            <th class="py-2 px-4">NAMA</th>
                            <th class="py-2 px-4">AGAMA</th>
                            <th class="py-2 px-4">EMAIL</th>
                            <th class="py-2 px-4">HANDPHONE</th>
                            <th class="py-2 px-4">JK</th>
                            <th class="py-2 px-4">STATUS</th>
                            <th class="py-2 px-4">VERIFIKASI</th>
                            <th class="py-2 px-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4">{{ $loop->iteration }}</td>
                                <td class="py-2 px-4">
                                    <img src="{{ $data->gambar ? asset('uploads/') . '/' . $data->gambar : url('wp-upload/admin.png') }}"
                                        class="w-10 h-10 rounded-full">
                                </td>
                                <td class="py-2 px-4">{{ $data->nim }}</td>
                                <td class="py-2 px-4">{{ $data->name }}</td>
                                <td class="py-2 px-4">{{ $data->agama }}</td>
                                <td class="py-2 px-4">{{ $data->email }}</td>
                                <td class="py-2 px-4">{{ $data->handphone }}</td>
                                <td class="py-2 px-4">{{ $data->jenis_kelamin }}</td>
                                <td class="py-2 px-4">{{ $data->level }}</td>
                                <td class="py-2 px-4">
                                    <div class="flex flex-wrap gap-1">
                                        <a class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 inline-flex items-center text-sm"
                                            href="{{ url('/show_user') }}/{{ $data->id }}">
                                            <i class="fas fa-check-circle mr-1"></i> Verifikasi
                                        </a>
                                    </div>
                                </td>
                                <td class="py-2 px-4">
                                    <div class="flex flex-wrap gap-1">
                                        <a class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 inline-flex items-center text-sm"
                                            href="{{ url('/show_user') }}/{{ $data->id }}">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">
            {{ $user->links('vendor.pagination.bootstrap-4') }}
        </div>
    </section>
@endsection

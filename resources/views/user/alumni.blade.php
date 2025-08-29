@extends('layouts/backend')
@section('title', 'Daftar Alumni')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold text-gray-800">Daftar Alumni</h4>
                <ol class="flex space-x-2 text-sm text-gray-600">
                    <li><a href="{{ url('/home') }}" class="hover:underline">Home</a></li>
                    <li>Alumni</li>
                </ol>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <a href="#" data-toggle="modal" data-target="#import"
                        class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">Import Excel</a>
                    <a href="{{ url('export_excel') }}"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Export Excel</a>
                </div>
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
                            <th class="py-2 px-4">AGAMA</th>
                            <th class="py-2 px-4">EMAIL</th>
                            <th class="py-2 px-4">HANDPHONE</th>
                            <th class="py-2 px-4">JK</th>
                            <th class="py-2 px-4">LULUS</th>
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
                                <td class="py-2 px-4">{{ $data->nim }}</td>
                                <td class="py-2 px-4">{{ $data->name }}</td>
                                <td class="py-2 px-4">{{ $data->agama }}</td>
                                <td class="py-2 px-4">{{ $data->email }}</td>
                                <td class="py-2 px-4">{{ $data->handphone }}</td>
                                <td class="py-2 px-4">{{ $data->jenis_kelamin }}</td>
                                <td class="py-2 px-4">
                                    <span
                                        class="bg-red-500 text-white px-2 py-1 rounded-md">{{ $data->tahun_lulus }}</span>
                                </td>
                                <td class="py-2 px-4">
                                    <div class="flex space-x-1">
                                        <a class="bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 inline-flex items-center text-sm"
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
        {{ $user->links('vendor.pagination.bootstrap-4') }}
    </section>
    <br>

    <form class="form-horizontal" method="POST" action="{{ url('/import_alumni') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal fade" id="import" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Import Data Alumni</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Pilih File dengan format (xlsx, xls)</label>
                            <input type="file" name="file" class="form-control">
                        </div>
                        <div class="form-group">
                            <a href="{{ url('uploads/FORMAT.xlsx') }}" class="text-blue-500 hover:underline"><b>Download
                                    Format</b></a>
                        </div>
                    </div>
                    <div class="modal-footer justify-between">
                        <button type="button" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600"
                            data-dismiss="modal">Close</button>
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection

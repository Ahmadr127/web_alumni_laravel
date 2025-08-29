@extends('layouts/backend')
@section('title', 'Master Halaman / Page')
@section('content-header')

    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h4 class="text-2xl font-semibold text-gray-800">Pages</h4>
            </div>
            <nav class="flex">
                <ol class="flex items-center space-x-2">
                    <li><a href="#" class="text-blue-600 hover:text-blue-800">Home</a></li>
                    <li><span class="text-gray-500 mx-2">/</span></li>
                    <li class="text-gray-500">Pages</li>
                </ol>
            </nav>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Card Header -->
            <div class="p-4 flex justify-between items-center border-b border-gray-200">
                <a href="{{ route('laman.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fa fa-plus mr-2"></i> Tambah
                </a>

                <form action="{{ url('/laman') }}" method="GET" class="flex">
                    @csrf
                    <div class="flex">
                        <input type="text" name="cari" placeholder="Cari Judul Page"
                            class="px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white hover:bg-blue-600 border border-blue-500 transition-colors">
                            Cari
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white hover:bg-red-600 border border-red-500 rounded-r-lg transition-colors">
                            Refresh
                        </button>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link
                                URL</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                colspan="2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($laman as $data)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($data->user->gambar == null)
                                        <img src="{{ url('wp-upload/admin.png') }}"
                                            class="h-10 w-10 rounded-full object-cover" alt="Profile">
                                    @else
                                        <img src="{{ asset('uploads/user/' . $data->user->gambar) }}"
                                            class="h-10 w-10 rounded-full object-cover" alt="Profile">
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $data->judul }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ $data->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:text-blue-800">
                                    <a href="">{{ $data->page }}{{ $data->slug }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $data->created_at }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('laman.edit', $data->id) }}"
                                        class="inline-flex items-center px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded transition-colors">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button
                                        class="inline-flex items-center px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded transition-colors delete"
                                        kode-hapus="{{ $data->id }}" uraian="{{ $data->nama }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $laman->links() }}
            </div>
        </div>
    </div>

@endsection

@section('footer')
    <script>
        $('.delete').click(function() {
            var kode = $(this).attr('kode-hapus');
            var uraian = $(this).attr('uraian');
            swal({
                    title: "Yakin...?",
                    text: "Data " + uraian + " Akan di Hapus  ? ",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location = "laman/" + kode + "/delete";
                    }
                });
        });
    </script>
@stop

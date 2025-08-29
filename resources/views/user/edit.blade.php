@extends('layouts/backend')
@section('title', 'Form User')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold text-gray-800">Form Update Data</h4>
                <ol class="flex space-x-2 text-sm text-gray-600">
                    <li><a href="#" class="hover:underline">Edit</a></li>
                    <li>Alumni</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Display validation errors if any -->
    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">Ada beberapa masalah dengan data yang dimasukkan.</span>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Display success message if any -->
    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <section class="content">
        <div class="container mx-auto">
            <form id="alumniForm" class="flex flex-wrap" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')
                <div class="w-full md:w-1/2 p-4">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-800">Form Alumni</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">NIM</label>
                                    <input type="text" name="nim" value="{{ $user->nim }}"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        placeholder="NIM ex : 201522009">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ $user->name }}"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        placeholder="Nama Lengkap">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email Aktif</label>
                                    <input type="email" name="email" value="{{ $user->email }}"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        placeholder="Email Aktif">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">HandPhone</label>
                                    <input type="text" name="handphone" value="{{ $user->handphone }}"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        placeholder="No HP 12 Digit">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" value="{{ $user->tanggal_lahir }}"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" value="{{ $user->tempat_lahir }}"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        placeholder="Tempat Lahir">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                                    <textarea
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        name="alamat" rows="4" placeholder="Alamat">{{ $user->alamat }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/2 p-4">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-800">Form Alumni</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Prodi</label>
                                    <select name="prodi"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        @foreach ($jurusan as $item)
                                            <option value={{ $item->id }}
                                                {{ $item->id == $user->kode_prodi ? 'selected' : '' }}>{{ $item->uraian }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tahun Lulus</label>
                                    <input type="text" name="tahun_lulus" placeholder="Tahun Lulus Contoh : 2020"
                                        value="{{ $user->tahun_lulus }}" maxlength="4"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                                    <select name="jenis_kelamin"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="Laki-Laki"
                                            {{ $user->jenis_kelamin == 'Laki-Laki' ? 'selected' : '' }}>Laki - Laki
                                        </option>
                                        <option value="Perempuan"
                                            {{ $user->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Agama</label>
                                    <select name="agama"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="Islam" {{ $user->agama == 'Islam' ? 'selected' : '' }}>Islam
                                        </option>
                                        <option value="Protestan" {{ $user->agama == 'Protestan' ? 'selected' : '' }}>
                                            Protestan</option>
                                        <option value="Katolik" {{ $user->agama == 'Katolik' ? 'selected' : '' }}>Katolik
                                        </option>
                                        <option value="Hindu" {{ $user->agama == 'Hindu' ? 'selected' : '' }}>Hindu
                                        </option>
                                        <option value="Buddha" {{ $user->agama == 'Buddha' ? 'selected' : '' }}>Buddha
                                        </option>
                                        <option value="Khonghucu" {{ $user->agama == 'Khonghucu' ? 'selected' : '' }}>
                                            Khonghucu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Judul Penelitian</label>
                                    <textarea
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        name="karya" rows="2" placeholder="Judul Tugas Akhir / KTI">{{ $user->karya }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status User</label>
                                    <select name="level"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="Tidak Aktif" {{ $user->level == 'Tidak Aktif' ? 'selected' : '' }}>
                                            Tidak Aktif</option>
                                        <option value="Alumni" {{ $user->level == 'Alumni' ? 'selected' : '' }}>Alumni
                                        </option>
                                        <option value="Dosen" {{ $user->level == 'Dosen' ? 'selected' : '' }}>Dosen
                                        </option>
                                        <option value="Admin" {{ $user->level == 'Admin' ? 'selected' : '' }}>
                                            Administrator</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Pilih Gambar</label>
                                    <input type="file" name="gambar"
                                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    <p class="mt-2 text-sm text-gray-500">Size 1 Mb, Hanya Bisa, JPG,PNG</p>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end space-x-4">
                                <a href="{{ url('/user') }}" class="text-blue-500 hover:underline">Batal</a>
                                <button type="reset"
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-md shadow hover:bg-yellow-600">Reset</button>
                                <button type="submit" id="submitBtn"
                                    class="bg-green-500 text-white px-4 py-2 rounded-md shadow hover:bg-green-600">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        console.log('Edit form initialized');
        
        // For edit form, password is not required
        $('input[name="password"]').prop('required', false);
        
        // Form debugging on submit
        $('#alumniForm').on('submit', function() {
            // Log form data for debugging
            console.log('Edit form submission started');
            const formData = new FormData(this);
            console.log('Form data collected:');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }
            
            // Let the form submit normally
            return true;
        });
    });
</script>
@endpush

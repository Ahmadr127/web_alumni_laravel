@extends('layouts/backend')
@section('title', 'Form User')
@section('content-header')
    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <!-- Additional header content can be added here -->
                </div>
                <div>
                    <ol class="flex space-x-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:underline">Tambah</a></li>
                        <li class="text-gray-500">/ Alumni</li>
                    </ol>
                </div>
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
            <form id="alumniForm" class="flex flex-wrap -mx-4" action="{{ url('/user') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="w-full md:w-1/2 px-4 mb-6">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <div class="bg-blue-500 text-white p-4">
                            <h3 class="text-lg font-semibold">Form Alumni</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">NIM</label>
                                <input type="text" name="nim" value="{{ old('nim') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="NIM ex : 201522009">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Nama Lengkap">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Aktif</label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Email Aktif">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password</label>
                                <input type="password" name="password" value="{{ old('password') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Password">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">HandPhone</label>
                                <input type="text" name="handphone" value="{{ old('handphone') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Hp">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Tempat Lahir">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                                <textarea class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    name="alamat" placeholder="Alamat">{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Kedua -->
                <div class="w-full md:w-1/2 px-4 mb-6">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <div class="bg-blue-500 text-white p-4">
                            <h3 class="text-lg font-semibold">Form Alumni</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Prodi</label>
                                <select name="prodi"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    @foreach ($jurusan as $item)
                                        <option value={{ $item->id }}>{{ $item->uraian }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tahun Lulus</label>
                                <select name="tahun_lulus"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <?php
                                    $year = date('Y');
                                    $min = $year - 10;
                                    $max = $year;
                                    for ($i = $max; $i >= $min; $i--) {
                                        echo '<option value=' . $i . '>' . $i . '</option>';
                                    } ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                                <select name="jenis_kelamin"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="Laki-Laki">Laki - Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Agama</label>
                                <select name="agama"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="Islam">Islam</option>
                                    <option value="Protestan">Protestan</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Khonghucu">Khonghucu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Judul TA / KTI</label>
                                <textarea class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    name="karya" placeholder="Judul Tugas Akhir / KTI">{{ old('karya') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status User</label>
                                <select name="level"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                    <option value="Alumni">Alumni</option>
                                    <option value="Dosen">Dosen</option>
                                    <option value="Admin">Administrator</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Upload Gambar</label>
                                <input type="file" name="gambar"
                                    class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-gray-500 mt-1">Max. 1 Mb</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 flex justify-end space-x-2">
                            <a href="{{ url('/user') }}"
                                class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Batal</a>
                            <button type="reset"
                                class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">Reset</button>
                            <button type="submit" id="submitBtn"
                                class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">Simpan</button>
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
        // Log that the document is ready
        console.log('Document ready, form initialized');
        
        // Debug form fields
        $('#alumniForm').on('submit', function() {
            // Log form data for debugging
            console.log('Form submission started');
            
            // Log form data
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

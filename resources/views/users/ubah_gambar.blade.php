@extends('layouts/backend')
@section('title', 'Ganti Profil')
@section('content-header')

    <section class="content-header">
        <div class="container mx-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Ganti Photo Profil</h3>
                <ol class="flex space-x-2 text-sm text-gray-600">
                    <li><a href="{{ url('/home') }}" class="hover:underline">Home</a></li>
                    <li>Ganti Profil</li>
                </ol>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container mx-auto">
            <div class="flex flex-wrap">
                <div class="w-full md:w-1/2 p-4">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-800">{{ Auth::user()->name }}</h3>
                        </div>
                        <form class="p-6" method="POST" action="{{ route('photo_profil.update', Auth::user()->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="space-y-4">
                                <div class="text-center">
                                    @if (Auth()->user()->gambar == null)
                                        <img class="w-24 h-24 rounded-full mx-auto" src="{{ url('wp-upload/admin.png') }}"
                                            alt="">
                                    @else
                                        <img class="w-24 h-24 rounded-full mx-auto"
                                            src="{{ asset('uploads/' . Auth::user()->gambar) }}" alt="">
                                    @endif
                                </div>
                                @if ($errors->has('gambar'))
                                    <div class="mt-2 text-sm text-red-600">
                                        {{ $errors->first('gambar') }}
                                    </div>
                                @endif
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Pilih Gambar</label>
                                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/jpg"
                                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    <p class="mt-1 text-xs text-gray-500">Format yang diperbolehkan: JPG, JPEG, PNG. Maksimal 5MB.</p>
                                </div>
                            </div>
                            <div class="mt-6 flex justify-end">
                                <button type="submit"
                                    class="bg-green-500 text-white px-4 py-2 rounded-md shadow hover:bg-green-600">Ganti
                                    Profil</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

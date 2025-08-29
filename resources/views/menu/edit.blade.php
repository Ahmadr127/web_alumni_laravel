@extends('layouts/backend')
@section('title', 'Setting Menu')
@section('content-header')
    <div class="container mx-auto px-4 py-6">
        <div class="w-full">
            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-primary px-6 py-4 flex justify-between items-center">
                    <h3 class="text-white text-lg font-medium">FORM EDIT MENU</h3>
                    <nav class="flex">
                        <ol class="flex items-center space-x-2 text-sm">
                            <li><a href="#" class="text-white/80 hover:text-white">Home</a></li>
                            <li><span class="text-white/50 mx-2">/</span></li>
                            <li class="text-white/80">Edit Menu</li>
                        </ol>
                    </nav>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Form Section - mengambil 8 kolom di layar besar -->
                    <div class="lg:col-span-8 p-6">
                        <form action="{{ route('menu.update', $menu->id) }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')

                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                                <input type="text" name="title" value="{{ $menu->title }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                    placeholder="Title">
                            </div>

                            <!-- Link -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Link</label>
                                <input type="text" name="link" value="{{ $menu->link }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                    placeholder="Link">
                            </div>

                            <!-- Icon -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Icon</label>
                                <input type="text" name="icon" value="{{ $menu->icon }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                    placeholder="Icon">
                            </div>

                            <!-- Jenis URL -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis URL</label>
                                <select name="jenis"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <option value="Internal" {{ $menu->jenis == 'Internal' ? 'selected' : '' }}>Internal
                                    </option>
                                    <option value="Ekternal" {{ $menu->jenis == 'Ekternal' ? 'selected' : '' }}>Eksternal
                                    </option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="flex space-x-4 pt-6 border-t border-gray-200">
                                <a href="{{ url('/menu') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                                    <i class="fa fa-reply mr-2"></i> Batal
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                                    <i class="fa fa-send mr-2"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Info Section - mengambil 4 kolom di layar besar -->
                    <div class="lg:col-span-4 bg-gray-50 p-6 border-l border-gray-200">
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 mb-2">Informasi Menu</h4>
                                <p class="text-sm text-gray-600">
                                    Gunakan form ini untuk mengubah pengaturan menu. Pastikan untuk mengisi semua field yang
                                    diperlukan.
                                </p>
                            </div>

                            <div>
                                <h5 class="text-sm font-medium text-gray-900 mb-2">Icon Guide</h5>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p>Contoh penggunaan icon:</p>
                                    <ul class="list-disc pl-4 space-y-1">
                                        <li>fa fa-home</li>
                                        <li>fa fa-user</li>
                                        <li>fa fa-cog</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

    @extends('layouts/backend')
    @section('title', 'Ganti Password')
    @section('content-header')

        <section class="content-header">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Ganti Password</h3>
                    <ol class="flex space-x-2 text-sm text-gray-600">
                        <li><a href="{{ url('/home') }}" class="hover:text-blue-600 transition duration-150">Home</a></li>
                        <li class="text-gray-400">/</li>
                        <li>Ganti Password</li>
                    </ol>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="container mx-auto px-4">
                <div class="flex">
                    <div class="w-1/2">
                        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
                            <div class="px-8 py-6 border-b border-gray-200">
                                <h4 class="text-xl font-semibold text-gray-800">Form Ganti Password</h4>
                            </div>
                            <form class="p-8" method="POST" action="{{ route('password.update', Auth::user()->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="space-y-6">
                                    <div>
                                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                            Password Baru
                                        </label>
                                        <div class="relative">
                                            <input type="password" name="password" id="password"
                                                class="w-full px-4 py-3.5 text-gray-700 border border-gray-300 rounded-lg
                                            focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                            placeholder-gray-400 transition duration-200
                                            shadow-sm text-base"
                                                placeholder="Masukkan password baru">
                                        </div>
                                        @if ($errors->has('password'))
                                            <div class="mt-2 text-sm text-red-600">
                                                {{ $errors->first('password') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <label for="password_confirmation"
                                            class="block text-sm font-medium text-gray-700 mb-2">
                                            Konfirmasi Password
                                        </label>
                                        <div class="relative">
                                            <input type="password" name="password_confirmation" id="password_confirmation"
                                                class="w-full px-4 py-3.5 text-gray-700 border border-gray-300 rounded-lg
                                            focus:ring-2 focus:ring-blue-500 focus:border-transparent
                                            placeholder-gray-400 transition duration-200
                                            shadow-sm text-base"
                                                placeholder="Konfirmasi password baru">
                                        </div>
                                        @if ($errors->has('password_confirmation'))
                                            <div class="mt-2 text-sm text-red-600">
                                                {{ $errors->first('password_confirmation') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-end space-x-4">
                                    <a href="{{ url('/home') }}"
                                        class="px-6 py-3 text-sm font-medium text-gray-700 hover:text-gray-500 
                                    transition duration-150 ease-in-out">
                                        Batal
                                    </a>
                                    <button type="submit"
                                        class="px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg
                                    hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 
                                    focus:ring-offset-2 transition duration-150 ease-in-out shadow-md">
                                        Ganti Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="w-1/2"></div>
                </div>
            </div>
        </section>
    @endsection

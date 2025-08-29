<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title')</title>
    <meta name="_token" content="{{ csrf_token() }}" />
    <meta name="author" content="Ardiansyah">
    <meta name="generator" content="Ardiansyah">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- <link rel="stylesheet" href="{{ url('backend/plugins/fontawesome-free/css/all.min.css') }}"> --}}
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css" />
    <link href="https://netdna.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    {{-- <link rel="stylesheet" href="{{ url('backend/dist/css/adminlte.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ url('backend/dist/css/sb-admin-2.min.css') }}"> --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('backend/plugins/toastr/toastr.min.css') }}">
    <link rel="shortcut icon" href="{{ url('wp-upload/admin.png') }}">
    {{-- <link rel="stylesheet" href="{{ url('backend/plugins/summernote/summernote-bs4.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ url('backend/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css') }}"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script src="//unpkg.com/alpinejs" defer></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        secondary: '#3730a3'
                    }
                }
            }
        }
    </script>

    <!-- Tambahkan CKEditor dari CDN yang stabil -->
    <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>

    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    @stack('styles')
</head>

<body class="bg-gray-100">
    @php
        $currentUrl = request()->path();
        $profileUrls = ['users', 'photo_profil', 'password'];
        $masterDataUrls = ['jurusan', 'slide', 'setup/1/edit', 'laman', 'menu', 'kelompok', 'album', 'daftar-video'];
        $kontenUrls = ['kategori', 'berita'];
        $alumniUrls = ['user', 'daftar-alumni', 'daftar-dosen', 'daftar-tidak-aktif', 'laporan-tahun'];
        $surveyAdminUrls = ['survey', 'survey/hasil'];
        $surveyUserUrls = ['survey/isi', 'jawaban/riwayat'];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar Mobile Backdrop -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden"
            @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <aside :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-indigo-600 to-indigo-700 transform 
                      transition-transform duration-300 lg:translate-x-0 lg:relative lg:inset-auto overflow-y-auto flex flex-col justify-between">

            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-4 bg-indigo-800/80">
                <a href="{{ url('/home') }}" class="flex items-center space-x-3">
                    <img src="{{ url('wp-upload/admin.png') }}" class="w-8 h-8 rounded-full" alt="Logo">
                    <span class="text-white font-bold text-lg">PORTAL ALUMNI</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- User Panel -->
            <div class="p-4 border-b border-gray-700/50">
                <div class="flex items-center space-x-3">
                    @if (Auth()->user()->gambar)
                        <img src="{{ asset('uploads/' . Auth::user()->gambar) }}"
                            class="w-12 h-12 rounded-full object-cover">
                    @else
                        <img src="{{ asset('path/to/default-image.png') }}" class="w-12 h-12 rounded-full object-cover">
                    @endif
                    <div class="flex-1">
                        <p class="text-white font-medium truncate">{{ Auth::user()->name }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-4 px-3 space-y-2 flex-1">
                <!-- Beranda -->
                <a href="{{ url('/home') }}"
                    class="flex items-center px-4 py-3 text-white hover:bg-indigo-500/20 rounded-lg transition-colors">
                    <i class="fa-solid fa-podcast w-5 h-5 mr-4"></i>
                    <span>BERANDA</span>
                    <span class="ml-auto px-2 py-0.5 text-xs bg-indigo-500 text-white rounded">Dashboard</span>
                </a>

                <!-- Menu Profil -->
                <div x-data="{ open: {{ in_array($currentUrl, $profileUrls) ? 'true' : 'false' }} }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center w-full px-4 py-3 text-white hover:bg-indigo-500/20 rounded-lg transition-colors"
                        :class="{ 'bg-indigo-500/20': open }">
                        <i class="fa-solid fa-user w-5 h-5 mr-4"></i>
                        <span>PROFIL</span>
                        <i class="fas fa-angle-down ml-auto transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="pl-8 mt-1 space-y-1">
                        <a href="{{ url('/users') }}"
                            class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('users') ? 'bg-indigo-500/20' : '' }}">
                            <i class="fa fa-check w-4 h-4 mr-3"></i>
                            <span>Ubah Biodata</span>
                        </a>
                        <a href="{{ url('photo_profil') }}"
                            class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('photo_profil') ? 'bg-indigo-500/20' : '' }}">
                            <i class="fa fa-check w-4 h-4 mr-3"></i>
                            <span>Profil</span>
                        </a>
                        <a href="{{ url('password') }}"
                            class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('password') ? 'bg-indigo-500/20' : '' }}">
                            <i class="fa fa-check w-4 h-4 mr-3"></i>
                            <span>Ganti Password</span>
                        </a>
                    </div>
                </div>

                @if (Auth()->user()->level == 'Admin')
                    <!-- Master Data -->
                    <div x-data="{ open: {{ in_array($currentUrl, $masterDataUrls) ? 'true' : 'false' }} }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center w-full px-4 py-3 text-white hover:bg-indigo-500/20 rounded-lg transition-colors"
                            :class="{ 'bg-indigo-500/20': open }">
                            <i class="fa-solid fa-database w-5 h-5 mr-4"></i>
                            <span>MASTER DATA</span>
                            <i class="fas fa-angle-down ml-auto transition-transform"
                                :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="pl-8 mt-1 space-y-1">
                            <a href="{{ url('/jurusan') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('jurusan') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Master Jurusan</span>
                            </a>
                            <a href="{{ url('/slide') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('slide') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Slide</span>
                            </a>
                            <a href="{{ url('setup/1/edit') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('setup/1/edit') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Profil</span>
                            </a>
                            <a href="{{ url('/laman') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('laman') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Pages</span>
                            </a>
                            <a href="{{ url('/menu') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('menu') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Menu</span>
                            </a>
                            <a href="{{ url('/kelompok') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('kelompok') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Daftar Album</span>
                            </a>
                            <a href="{{ url('/album') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('album') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Kumpulan Photo</span>
                            </a>
                            <a href="{{ url('/daftar-video') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('daftar-video') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Daftar Video</span>
                            </a>
                        </div>
                    </div>

                    <!-- Konten -->
                    <div x-data="{ open: {{ in_array($currentUrl, $kontenUrls) ? 'true' : 'false' }} }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center w-full px-4 py-3 text-white hover:bg-indigo-500/20 rounded-lg transition-colors"
                            :class="{ 'bg-indigo-500/20': open }">
                            <i class="fa-solid fa-file-alt w-5 h-5 mr-4"></i>
                            <span>KONTEN</span>
                            <i class="fas fa-angle-down ml-auto transition-transform"
                                :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="pl-8 mt-1 space-y-1">
                            <a href="{{ url('/kategori') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('kategori') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Kategori Konten</span>
                            </a>
                            <a href="{{ url('/berita') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('berita') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Daftar Konten</span>
                            </a>
                        </div>
                    </div>

                    <!-- Data Alumni -->
                    <div x-data="{ open: {{ in_array($currentUrl, $alumniUrls) ? 'true' : 'false' }} }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center w-full px-4 py-3 text-white hover:bg-indigo-500/20 rounded-lg transition-colors"
                            :class="{ 'bg-indigo-500/20': open }">
                            <i class="fa-solid fa-users w-5 h-5 mr-4"></i>
                            <span>DATA ALUMNI</span>
                            <i class="fas fa-angle-down ml-auto transition-transform"
                                :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="pl-8 mt-1 space-y-1">
                            <a href="{{ url('/user') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('user') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Tambah Alumni</span>
                            </a>
                            <a href="{{ url('/daftar-alumni') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('daftar-alumni') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Daftar Alumni</span>
                            </a>
                            <a href="{{ url('/daftar-dosen') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('daftar-dosen') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Daftar Dosen</span>
                            </a>
                            <a href="{{ url('/daftar-tidak-aktif') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('daftar-tidak-aktif') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check w-4 h-4 mr-3"></i>
                                <span>Alumni Tidak Aktif</span>
                            </a>
                            <a href="{{ url('/laporan-tahun') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('laporan-tahun') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-check-circle w-4 h-4 mr-3"></i>
                                <span>Laporan Alumni</span>
                            </a>
                        </div>
                    </div>

                    <!-- Survey Admin -->
                    <div x-data="{ open: {{ in_array($currentUrl, $surveyAdminUrls) ? 'true' : 'false' }} }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center w-full px-4 py-3 text-white hover:bg-indigo-500/20 rounded-lg transition-colors"
                            :class="{ 'bg-indigo-500/20': open }">
                            <i class="fa-solid fa-chart-line w-5 h-5 mr-4"></i>
                            <span>SURVEI</span>
                            <i class="fas fa-angle-down ml-auto transition-transform"
                                :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="pl-8 mt-1 space-y-1">
                            <a href="{{ route('survey.index') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('survey') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-list w-4 h-4 mr-3"></i>
                                <span>Daftar Survei</span>
                            </a>
                            <a href="{{ route('survey.hasil') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('survey/hasil') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-chart-bar w-4 h-4 mr-3"></i>
                                <span>Hasil Survei</span>
                            </a>
                        </div>
                    </div>
                @elseif(Auth()->user()->level == 'User' || Auth()->user()->level == 'Alumni' || Auth()->user()->level == 'Dosen' || Auth()->user()->level == 'Tidak Aktif')
                    <!-- Menu User -->
                    @if(Auth()->user()->level == 'Dosen')
                    <a href="{{ url('/kelompok') }}"
                        class="flex items-center px-4 py-2 text-white hover:bg-indigo-500/20 rounded-lg {{ request()->is('kelompok') ? 'bg-indigo-500/20' : '' }}">
                        <i class="fa fa-check-circle w-5 h-5 mr-3"></i>
                        <span>Daftar Album</span>
                    </a>
                    <a href="{{ url('/daftar-video') }}"
                        class="flex items-center px-4 py-2 text-white hover:bg-indigo-500/20 rounded-lg {{ request()->is('daftar-video') ? 'bg-indigo-500/20' : '' }}">
                        <i class="fa fa-check w-5 h-5 mr-3"></i>
                        <span>Daftar Video</span>
                    </a>
                    @endif

                    <!-- Survey User - Only show for User, Alumni, and Dosen -->
                    @if(Auth()->user()->level == 'User' || Auth()->user()->level == 'Alumni' || Auth()->user()->level == 'Dosen')
                    <div x-data="{ open: {{ in_array($currentUrl, $surveyUserUrls) ? 'true' : 'false' }} }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center w-full px-4 py-2 text-white hover:bg-indigo-500/20 rounded-lg"
                            :class="{ 'bg-indigo-500/20': open }">
                            <i class="fa fa-poll w-5 h-5 mr-3"></i>
                            <span>SURVEI</span>
                            <i class="fas fa-angle-down ml-auto transition-transform"
                                :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="pl-4 mt-1 space-y-1">
                            <a href="{{ route('survey.isi') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('survey/isi') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-edit w-4 h-4 mr-3"></i>
                                <span>Isi Survei</span>
                            </a>
                            <a href="{{ route('jawaban.riwayat') }}"
                                class="flex items-center px-4 py-2 text-white/80 hover:bg-indigo-500/20 rounded-lg {{ request()->is('jawaban/riwayat') ? 'bg-indigo-500/20' : '' }}">
                                <i class="fa fa-history w-4 h-4 mr-3"></i>
                                <span>Riwayat Survey</span>
                            </a>
                        </div>
                    </div>
                    @endif
                @endif
            </nav>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="sticky top-0 z-40 bg-white shadow-sm">
                <div class="flex items-center justify-between px-4 py-3">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bars w-6 h-6"></i>
                    </button>

                    <!-- Search -->
                    <form action="{{ url('/home') }}" method="GET" class="flex-1 max-w-xl mx-4">
                        <div class="relative">
                            <input type="text" name="s"
                                class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                placeholder="Cari Nama Alumni" value="{{ request('s') }}">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                    </form>

                    <!-- Profile Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">
                            <span class="text-gray-700">{{ Auth::user()->name }}</span>
                            @if (Auth()->user()->gambar)
                                <img src="{{ asset('uploads/' . Auth::user()->gambar) }}"
                                    class="w-10 h-10 rounded-full object-cover">
                            @else
                                <img src="{{ asset('path/to/default-image.png') }}"
                                    class="w-10 h-10 rounded-full object-cover">
                            @endif
                        </button>

                        <!-- Profile Dropdown Menu -->
                        <div x-show="open" x-transition @click.away="open = false"
                            class="absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-lg py-2 z-50">
                            <a href="{{ url('/users') }}" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-center">
                                    <i class="fas fa-user text-gray-400 w-5 h-5 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Ubah Profil Anda</p>
                                        <p class="text-xs text-gray-500">Terakhir diubah
                                            {{ Auth::user()->updated_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t border-gray-200"></div>
                            <a href="{{ url('/photo_profil') }}" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-center">
                                    <i class="fas fa-camera text-gray-400 w-5 h-5 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Ganti Foto Profil</p>
                                        <p class="text-xs text-gray-500">Foto Anda</p>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t border-gray-200"></div>
                            <a href="{{ url('/password') }}" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-center">
                                    <i class="fas fa-key text-gray-400 w-5 h-5 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Ganti Password</p>
                                        <p class="text-xs text-gray-500">Ubah Password Anda</p>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t border-gray-200"></div>
                            <a href="{{ route('logout') }}" class="block px-4 py-3 hover:bg-gray-50"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="flex items-center">
                                    <i class="fas fa-sign-out-alt text-gray-400 w-5 h-5 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Logout</p>
                                        <p class="text-xs text-gray-500">Log Out</p>
                                    </div>
                                </div>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                            <div class="border-t border-gray-200"></div>
                            <a href="#" class="block px-4 py-3 hover:bg-gray-50">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-gray-400 w-5 h-5 mr-3"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Anda Bergabung</p>
                                        <p class="text-xs text-gray-500">
                                            {{ Auth::user()->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                <div class="container mx-auto px-4 py-6">
                    @yield('content-header')

                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white shadow-sm">
                <div class="px-4 py-3 text-center text-sm text-gray-600">
                    <strong>Developer &copy; <a href="https://www.instagram.com/diansiahaan663._/"
                            class="text-primary hover:underline">ARDIANSYAH</a></strong>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    {{-- <script src="{{ url('backend/plugins/jquery/jquery.min.js') }}"></script> --}}
    {{-- <script src="{{ url('backend/plugins/jquery-ui/jquery-ui.min.js') }}"></script> --}}
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <script src="{{ url('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('backend/plugins/summernote/summernote-bs4.min.js') }}"></script>

    <script src="{{ url('backend/dist/js/adminlte.js') }}"></script>
    <script src="{{ url('backend/dist/js/sb-admin-2.js') }}"></script>

    <script src="{{ url('backend/dist/js/demo.js') }}"></script>
    <script src="{{ url('backend/plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{ url('sweetalert.min.js') }}"></script>
    <script src="{{ url('js/alumni-form-validation.js') }}"></script>
    {{-- 
    <script>
        $(function() {
            $('.select2').select2()
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
        })
    </script> --}}
    {{-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> --}}
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> --}}

    <!-- Ganti Summernote yang lama dengan yang baru -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    <!-- Inisialisasi default Summernote -->
    <script>
        $(document).ready(function() {
            if ($('#summernote').length) {
                $('#summernote').summernote({
                    placeholder: 'Ketik disini...',
                    tabsize: 2,
                    height: 400,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    callbacks: {
                        onImageUpload: function(files) {
                            // Handle image upload jika diperlukan
                            for (let i = 0; i < files.length; i++) {
                                // Upload logic here
                            }
                        }
                    }
                });
            }
        });
    </script>

    <style>
        /* Sidebar utama */
        .custom-sidebar {
            background: linear-gradient(135deg, #120c6e, #1e1e1e) !important;
            /* Gradasi lebih banyak biru dengan hitam di bawah */
            color: #ffffff !important;
        }

        /* Teks dan ikon dalam sidebar */
        .custom-sidebar a {
            color: #ffffff !important;
            /* Teks tetap putih */
            font-weight: 500;
            /* Teks sedikit lebih tebal */
        }

        /* Warna saat menu di-hover */
        .custom-sidebar .nav-item:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            /* Efek hover transparan */
            border-radius: 5px;
            /* Membuat tepi melengkung */
        }

        /* Teks menu aktif */
        .custom-sidebar .nav-item .nav-link.active {
            background-color: #333333 !important;
            /* Warna abu gelap untuk menu aktif */
            border-radius: 5px;
            /* Efek melengkung */
            font-weight: 600;
            /* Teks lebih tebal */
        }

        /* Logo atau teks di bagian atas */
        .custom-sidebar .brand-link {
            background-color: #1e1e1e !important;
            /* Warna hitam bagian atas sidebar */
            color: #ffffff !important;
            font-size: 1.1rem;
            /* Sedikit lebih besar */
            font-weight: bold;
            /* Teks tebal */
        }

        /* Hover pada teks di bagian atas */
        /*.custom-sidebar .brand-link:hover {
    background-color:  #c2c8c5 !important; /* Warna lebih gelap saat di-hover
  }*/

        @media (min-width: 1024px) {
            .lg\:sidebar-expanded {
                margin-left: 16rem;
            }
        }

        /* Tambahan untuk memastikan smooth transition */
        .sidebar-transition {
            transition-property: transform, margin;
            transition-duration: 300ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>

    @stack('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Tambahkan script baru untuk CKEditor -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (document.querySelector('#editor')) {
                CKEDITOR.replace('editor', {
                    height: 400,
                    removeButtons: '',
                    toolbarGroups: [{
                            name: 'document',
                            groups: ['mode', 'document', 'doctools']
                        },
                        {
                            name: 'clipboard',
                            groups: ['clipboard', 'undo']
                        },
                        {
                            name: 'editing',
                            groups: ['find', 'selection', 'spellchecker', 'editing']
                        },
                        {
                            name: 'forms',
                            groups: ['forms']
                        },
                        {
                            name: 'basicstyles',
                            groups: ['basicstyles', 'cleanup']
                        },
                        {
                            name: 'paragraph',
                            groups: ['list', 'indent', 'blocks', 'align', 'bidi', 'paragraph']
                        },
                        {
                            name: 'links',
                            groups: ['links']
                        },
                        {
                            name: 'insert',
                            groups: ['insert']
                        },
                        {
                            name: 'styles',
                            groups: ['styles']
                        },
                        {
                            name: 'colors',
                            groups: ['colors']
                        },
                        {
                            name: 'tools',
                            groups: ['tools']
                        },
                        {
                            name: 'others',
                            groups: ['others']
                        }
                    ],
                    removePlugins: 'elementspath,resize',
                    extraPlugins: 'justify,font,colorbutton,forms,iframe,image',
                    filebrowserUploadMethod: 'form',
                    language: 'id',
                    height: '400px',
                    contentsCss: ['https://cdn.ckeditor.com/4.25.1/standard-all/contents.css']
                });
            }
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

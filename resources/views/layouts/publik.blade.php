<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Alumni">
    <meta name="author" content="Ardiansyah">
    <meta name="generator" content="Ardiansyah">
    <title>@yield('title')</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('uploads/') }}/{{ $setup->gambar }}" type="image/x-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('css/icon_fonts/css/all_icons.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @stack('styles')
</head>

<body class="loading">
    <!-- Loading Screen -->
    <div id="loading-screen" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white">
        <div class="relative">
            <!-- Spinner Utama -->
            <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>

            <!-- Inner Spinner -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <div class="w-8 h-8 border-4 border-transparent border-t-blue-400 rounded-full animate-spin"></div>
            </div>

            <!-- Loading Text -->
            <p
                class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-sm text-gray-600 font-medium whitespace-nowrap">
                Loading...
            </p>
        </div>
    </div>

    <div id="page">
        <header x-data="{ isOpen: false, isScrolled: false }" x-init="window.addEventListener('scroll', () => { isScrolled = window.pageYOffset > 20 })"
            :class="isScrolled ? 'bg-white shadow-md' : 'bg-opacity-10 bg-white backdrop-blur-sm'"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
            <nav class="mx-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="{{ url('/') }}" class="block">
                            <img src="{{ asset('uploads/') }}/{{ $setup->gambar }}" class="h-12 w-auto"
                                alt="{{ $setup->nama }}">
                        </a>
                    </div>

                    <!-- Menu dan Auth Buttons -->
                    <div class="hidden lg:flex items-center space-x-2">
                        <!-- Menu Items -->
                        <ul class="flex space-x-2">
                            @foreach ($menu as $menuItem)
                                <li x-data="{ isOpen: false }" class="relative group" @mouseover="isOpen = true"
                                    @mouseleave="isOpen = false">
                                    <div class="relative px-1.5">
                                        @if ($menuItem->jenis == 'Internal')
                                            <a href="{{ url($menuItem->link) }}"
                                                class="flex items-center text-sm font-medium transition-colors uppercase tracking-wide"
                                                :class="isScrolled ? 'text-gray-700 hover:text-blue-600' :
                                                    'text-white hover:text-blue-200'">
                                                <span>{{ $menuItem->title }}</span>
                                                @if (count($menuItem->childs))
                                                    <svg class="w-3.5 h-3.5 ml-0.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                @endif
                                            </a>
                                        @else
                                            <a href="{{ $menuItem->link }}"
                                                class="flex items-center text-sm font-medium transition-colors uppercase tracking-wide"
                                                :class="isScrolled ? 'text-gray-700 hover:text-blue-600' :
                                                    'text-white hover:text-blue-200'">
                                                <span>{{ $menuItem->title }}</span>
                                                @if (count($menuItem->childs))
                                                    <svg class="w-3.5 h-3.5 ml-0.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                @endif
                                            </a>
                                        @endif

                                        @if (count($menuItem->childs))
                                            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                                                x-transition:enter-start="opacity-0 translate-y-1"
                                                x-transition:enter-end="opacity-100 translate-y-0"
                                                class="absolute left-0 mt-0 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
                                                style="display: none;">
                                                <div class="py-1">
                                                    @include('publik.submenu', [
                                                        'childs' => $menuItem->childs,
                                                        'class' =>
                                                            'block px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors',
                                                    ])
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Auth Buttons -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ url('register') }}"
                                :class="isScrolled ? 'bg-blue-600 hover:bg-blue-700' : 'bg-blue-600/80 hover:bg-blue-700/80'"
                                class="px-4 py-2 text-white text-sm font-bold rounded transition-colors">
                                DAFTAR
                            </a>
                            <a href="{{ url('login') }}"
                                :class="isScrolled ? 'bg-blue-600 hover:bg-blue-700' : 'bg-blue-600/80 hover:bg-blue-700/80'"
                                class="px-4 py-2 text-white text-sm font-bold rounded transition-colors">
                                LOGIN
                            </a>
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="lg:hidden">
                        <button @click="isOpen = !isOpen"
                            :class="isScrolled ? 'text-gray-500 hover:text-gray-600' : 'text-white hover:text-gray-200'"
                            class="transition-colors focus:outline-none">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path x-show="!isOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                                <path x-show="isOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </nav>

            <!-- Mobile Menu Dropdown -->
            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="absolute top-16 left-0 right-0 bg-white shadow-lg rounded-b-lg border-t border-gray-100 lg:hidden"
                @click.away="isOpen = false">

                <!-- Mobile Menu Items -->
                <div class="px-4 py-3">
                    <div class="space-y-1">
                        @foreach ($menu as $menuItem)
                            <div x-data="{ subMenuOpen: false }" class="relative">
                                <!-- Menu Item -->
                                <div class="flex items-center justify-between">
                                    @if ($menuItem->jenis == 'Internal')
                                        <a href="{{ url($menuItem->link) }}"
                                            class="block py-2 text-base font-medium text-gray-700 hover:text-blue-600 transition-colors">
                                            {{ $menuItem->title }}
                                        </a>
                                    @else
                                        <a href="{{ $menuItem->link }}"
                                            class="block py-2 text-base font-medium text-gray-700 hover:text-blue-600 transition-colors">
                                            {{ $menuItem->title }}
                                        </a>
                                    @endif

                                    @if (count($menuItem->childs))
                                        <button @click="subMenuOpen = !subMenuOpen"
                                            class="p-2 text-gray-500 hover:text-blue-600 transition-colors">
                                            <svg class="w-5 h-5 transform transition-transform duration-200"
                                                :class="{ 'rotate-180': subMenuOpen }" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                <!-- Submenu -->
                                @if (count($menuItem->childs))
                                    <div x-show="subMenuOpen" x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                        x-transition:leave="transition ease-in duration-150"
                                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                        class="pl-4 mt-1 space-y-1 border-l-2 border-gray-100">
                                        @foreach ($menuItem->childs as $child)
                                            <a href="{{ url($child->link) }}"
                                                class="block py-2 text-sm text-gray-600 hover:text-blue-600 transition-colors">
                                                {{ $child->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Mobile Auth Buttons -->
                    <div class="mt-4 pt-4 border-t border-gray-100 space-y-2">
                        <a href="{{ url('register') }}"
                            class="block w-full px-4 py-2 text-center text-white text-sm font-bold bg-blue-600 rounded hover:bg-blue-700 transition-colors">
                            DAFTAR
                        </a>
                        <a href="{{ url('login') }}"
                            class="block w-full px-4 py-2 text-center text-white text-sm font-bold bg-blue-600 rounded hover:bg-blue-700 transition-colors">
                            LOGIN
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <main>

            @yield('content')

        </main>

        <!-- Footer dengan Tailwind CSS -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="container mx-auto px-4 md:px-8 lg:px-16 max-w-7xl">
                <!-- Grid Container -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                    <!-- Kolom 1: ALUMNI UNU -->
                    <div class="space-y-6">
                        <div>
                            <h5 class="text-lg font-semibold mb-4">ALUMNI UNU</h5>
                            <h6 class="text-base mb-2">Alamat</h6>
                            <p class="text-gray-300">Kuranji dalang</p>
                        </div>

                        <!-- Maps dengan padding dan rounded corners -->
                        <div class="w-full h-[250px] rounded-lg overflow-hidden border border-gray-700">
                            <iframe
                                src="https://maps.google.com/maps?q=Kuranji dalang&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                class="w-full h-full" loading="lazy" title="Lokasi Alumni UNU">
                            </iframe>
                        </div>

                        <!-- Social Media dengan spacing yang lebih baik -->
                        <div class="space-y-3">
                            <h6 class="text-sm font-medium">MEDIA KAMI</h6>
                            <div class="flex items-center space-x-6">
                                <a href="{{ $setup->facebook }}"
                                    class="text-white hover:text-blue-400 transition-colors">
                                    <i class="fab fa-facebook-f text-xl"></i>
                                </a>
                                <a href="{{ $setup->youtube }}"
                                    class="text-white hover:text-red-400 transition-colors">
                                    <i class="fab fa-youtube text-xl"></i>
                                </a>
                                <a href="{{ $setup->instagram }}"
                                    class="text-white hover:text-pink-400 transition-colors">
                                    <i class="fab fa-instagram text-xl"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom 2: Main Menu -->
                    <div class="md:px-4">
                        <h5 class="text-lg font-semibold mb-6">Main Menu</h5>
                        <ul class="space-y-3">
                            <li>
                                <a href="{{ url('login') }}"
                                    class="text-gray-300 hover:text-white transition-colors inline-flex items-center">
                                    <i class="fas fa-sign-in-alt w-5"></i>
                                    <span>Login</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('register') }}"
                                    class="text-gray-300 hover:text-white transition-colors inline-flex items-center">
                                    <i class="fas fa-user-plus w-5"></i>
                                    <span>Registrasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('blog') }}"
                                    class="text-gray-300 hover:text-white transition-colors inline-flex items-center">
                                    <i class="fas fa-newspaper w-5"></i>
                                    <span>Berita / Kegiatan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ $setup->youtube }}"
                                    class="text-gray-300 hover:text-white transition-colors inline-flex items-center">
                                    <i class="fas fa-video w-5"></i>
                                    <span>Video & Youtube</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Kolom 3: Kontak Kami -->
                    <div class="md:px-4">
                        <h5 class="text-lg font-semibold mb-6">Kontak Kami</h5>
                        <ul class="space-y-3">
                            <li>
                                <a href="tel://087861608686"
                                    class="text-gray-300 hover:text-white transition-colors inline-flex items-center">
                                    <i class="fas fa-phone w-5"></i>
                                    <span>087861608686</span>
                                </a>
                            </li>
                            <li>
                                <a href="mailto:diarsahsari663@gmail.com"
                                    class="text-gray-300 hover:text-white transition-colors inline-flex items-center">
                                    <i class="fas fa-envelope w-5"></i>
                                    <span>diarsahsari663@gmail.com</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Bottom dengan spacing yang lebih baik -->
                <div class="mt-12 pt-8 border-t border-gray-700">
                    <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
                        <!-- Language Selector -->
                        <div>
                            <select
                                class="bg-gray-800 text-white px-4 py-2 rounded-lg border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Bahasa Sasak">Bahasa Sasak</option>
                                <option value="Indonesia">Bahasa Indonesia</option>
                            </select>
                        </div>
                        <!-- Copyright -->
                        <div class="text-gray-400 text-center md:text-right">
                            <span>ALUMNI UNU</span>
                            <span class="mx-2">|</span>
                            <span>© Dibuat 6 bulan yang lalu</span>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Back to Top Button -->
        <button id="toTop"
            class="fixed bottom-8 right-8 bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition-colors transform hover:scale-105 focus:outline-none hidden">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>
    </div>

    <!-- Javascript -->

    <script defer src="{{ url('frontend/bootstrap/js/jquery.flexslider.js') }}"></script>
    <script>
        $(window).on('load', function() {
            'use strict';
            $('#carousel_slider').flexslider({
                animation: "slide",
                controlNav: false,
                animationLoop: false,
                slideshow: false,
                itemWidth: 280,
                itemMargin: 25,
                asNavFor: '#slider'
            });
            $('#slider').flexslider({
                animation: "fade",
                controlNav: false,
                animationLoop: false,
                slideshow: false,
                sync: "#carousel_slider",
                start: function(slider) {
                    $('body').removeClass('loading');
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.querySelector('header');

            function handleScroll() {
                if (header.__x) {
                    header.__x.$data.isScrolled = window.scrollY > 20;
                }
            }

            // Initial check
            handleScroll();

            // Add scroll event listener
            window.addEventListener('scroll', handleScroll);
        });
    </script>

    <script>
        // Back to Top functionality
        document.addEventListener('DOMContentLoaded', function() {
            var toTopButton = document.getElementById('toTop');

            // Tampilkan/sembunyikan tombol berdasarkan posisi scroll
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 200) {
                    toTopButton.classList.remove('hidden');
                } else {
                    toTopButton.classList.add('hidden');
                }
            });

            // Scroll ke atas saat tombol diklik
            toTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sembunyikan loading screen setelah konten dimuat
            const loadingScreen = document.getElementById('loading-screen');

            // Tambahkan timeout minimal 500ms untuk memastikan animasi terlihat
            setTimeout(() => {
                loadingScreen.classList.add('animate-fadeOut');
                setTimeout(() => {
                    loadingScreen.style.display = 'none';
                }, 500);
            }, 500);

            // Remove loading class from body
            setTimeout(() => {
                document.body.classList.remove('loading');
            }, 1000);
        });
    </script>

    <script>
        // Toggle body scroll when mobile menu is opened/closed
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.querySelector('body');

            Alpine.data('mobileMenu', () => ({
                isOpen: false,

                toggle() {
                    this.isOpen = !this.isOpen;
                    body.classList.toggle('menu-open', this.isOpen);
                },

                close() {
                    this.isOpen = false;
                    body.classList.remove('menu-open');
                }
            }));
        });
    </script>

    <style>
        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }

        .animate-fadeOut {
            animation: fadeOut 0.5s ease-out forwards;
        }

        /* Prevent content scroll when loading */
        body.loading {
            overflow: hidden;
        }

        /* Custom spinner animation */
        @keyframes custom-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: custom-spin 1s linear infinite;
        }

        /* Mobile menu backdrop */
        .backdrop-blur-mobile {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        /* Prevent body scroll when mobile menu is open */
        body.menu-open {
            overflow: hidden;
        }

        /* Mobile menu animation */
        @media (max-width: 1024px) {
            .mobile-menu-enter {
                opacity: 0;
                transform: translateY(-10px);
            }

            .mobile-menu-enter-active {
                opacity: 1;
                transform: translateY(0);
                transition: opacity 200ms, transform 200ms;
            }

            .mobile-menu-exit {
                opacity: 1;
                transform: translateY(0);
            }

            .mobile-menu-exit-active {
                opacity: 0;
                transform: translateY(-10px);
                transition: opacity 150ms, transform 150ms;
            }
        }
    </style>

</body>

</html>
@yield('footer')

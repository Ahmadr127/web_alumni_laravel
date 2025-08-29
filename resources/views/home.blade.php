    @extends('layouts/backend')
    @section('title', 'SISTEM ALUMNI')
    @section('content-header')


        @if (Auth()->user()->level == 'Tidak Aktif')
            <br><br>
            <section class="content">
                <div class="error-page text-center">
                    <img src="{{ url('wp-upload/cek.png') }}" class="mx-auto" width="300px" height="240px">
                    <h5 class="mt-4">Berhasil Terdaftar Sebagai Alumni</h5>
                    <p>Mohon bersabar, akun anda sedang ditinjau oleh Administrator</p>
                    <hr>
                    <p>Agar Proses Verifikasi Data Lebih Mudah, Harap lengkapi biodata anda dan gunakan photo asli anda
                        sebagai photo profil. Terimakasih</p>
                </div>
            </section>
        @else
            <div class="content-header">
                <div class="container mx-auto">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">
                            <?php
                            date_default_timezone_set('Asia/Jakarta');
                            $b = time();
                            $hour = date('G', $b);
                            if ($hour >= 0 && $hour <= 11) {
                                echo 'Selamat Pagi.';
                            } elseif ($hour >= 12 && $hour <= 14) {
                                echo 'Selamat Siang.';
                            } elseif ($hour >= 15 && $hour <= 17) {
                                echo 'Selamat Sore.';
                            } elseif ($hour >= 17 && $hour <= 18) {
                                echo 'Selamat Petang.';
                            } elseif ($hour >= 19 && $hour <= 23) {
                                echo 'Selamat Malam.';
                            }
                            ?>
                            {{ Auth::user()->name }}
                        </h4>
                        <ol class="flex space-x-2 text-sm text-gray-600">
                            <li><a href="#" class="hover:underline">Home</a></li>
                            <li>Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                <div class="container mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white shadow rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="text-sm font-semibold text-gray-600">Jumlah Alumni</div>
                                    <div class="text-2xl font-bold text-gray-800">{{ $jumlah_alumni->count() }}</div>
                                </div>
                                <div class="text-gray-300">
                                    <i class="ion ion-stats-bars fa-2x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="text-sm font-semibold text-gray-600">Jumlah Dosen</div>
                                    <div class="text-2xl font-bold text-gray-800">{{ $jumlah_dosen->count() }}</div>
                                </div>
                                <div class="text-gray-300">
                                    <i class="ion ion-stats-bars fa-2x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="text-sm font-semibold text-gray-600">Jumlah Konten</div>
                                    <div class="text-2xl font-bold text-gray-800">{{ $jumlah_konten->count() }}</div>
                                </div>
                                <div class="text-gray-300">
                                    <i class="ion ion-person-add fa-2x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white shadow rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="text-sm font-semibold text-gray-600">Jumlah Prodi</div>
                                    <div class="text-2xl font-bold text-gray-800">{{ $jumlah_jurusan->count() }}</div>
                                </div>
                                <div class="text-gray-300">
                                    <i class="ion ion-pie-graph fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-lg">
                        <div class="flex justify-between items-center p-4 border-b">
                            <h1 class="text-lg font-semibold">DAFTAR ALUMNI</h1>
                            <a href="{{ url('/home') }}" class="text-blue-500 hover:underline">
                                <i class="fa fa-refresh"></i> Refresh
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead>
                                    <tr class="w-full bg-gray-100 text-left text-sm font-semibold text-gray-600">
                                        <th class="py-2 px-4">LIHAT</th>
                                        <th class="py-2 px-4">PROFIL</th>
                                        <th class="py-2 px-4">NIM</th>
                                        <th class="py-2 px-4">NAMA</th>
                                        <th class="py-2 px-4">EMAIL</th>
                                        <th class="py-2 px-4">HANDPHONE</th>
                                        <th class="py-2 px-4">TGL LAHIR</th>
                                        <th class="py-2 px-4">JK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alumni as $data)
                                        <tr class="hover:bg-gray-50">
                                            <td class="py-2 px-4">
                                                <a class="text-blue-500 hover:underline"
                                                    href="{{ url('/show_user') }}/{{ $data->id }}">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                            <td class="py-2 px-4">
                                                @if ($data->gambar == null)
                                                    <img src="{{ url('wp-upload/admin.png') }}"
                                                        class="rounded-full w-10 h-10">
                                                @else
                                                    <img src="{{ asset('uploads/') }}/{{ $data->gambar }}"
                                                        class="rounded-full w-10 h-10">
                                                @endif
                                            </td>
                                            <td class="py-2 px-4">{{ $data->nim }}</td>
                                            <td class="py-2 px-4">{{ $data->name }}</td>
                                            <td class="py-2 px-4">{{ $data->email }}</td>
                                            <td class="py-2 px-4">{{ $data->handphone }}</td>
                                            <td class="py-2 px-4">{{ $data->tanggal_lahir }}</td>
                                            <td class="py-2 px-4">{{ $data->jenis_kelamin }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{ $alumni->links() }}
                </div>
            </section>
        @endif
    @endsection

@extends('layouts/backend')
@section('title', 'Detail Profil Alumni')

<style>
  [x-cloak] { display: none !important; }
  .skill-progress-bar { transition: width 1s ease-in-out; }
  .profile-header { background: linear-gradient(135deg, #3b82f6, #1e40af); }
</style>

@section('content-header')
<section class="content-header">
  <div class="container mx-auto">
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Detail Profil Alumni</h1>
      <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <a href="{{ url('/home') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600">
              <i class="fas fa-home mr-2"></i>
              Beranda
            </a>
          </li>
          <li aria-current="page">
            <div class="flex items-center">
              <i class="fas fa-chevron-right text-gray-400 mx-2 text-sm"></i>
              <span class="text-sm font-medium text-blue-600">Detail Profil Alumni</span>
            </div>
          </li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<div x-data="{ activeTab: 'biodata' }">
  <section class="content">
    <div class="container mx-auto">
      <div class="flex flex-wrap -mx-3">
        <div class="w-full md:w-1/3 px-3 mb-6">
          <!-- Card Profil -->
          <div class="bg-white shadow-lg rounded-xl overflow-hidden transform transition duration-300 hover:shadow-xl">
            <div class="profile-header px-6 py-8 text-center text-white">
              <div class="mb-4">
                @if ($daftar_user->gambar == null)
                  <img class="w-32 h-32 rounded-full mx-auto border-4 border-white shadow-md" src="{{ url('wp-upload/admin.png') }}" alt="Profil">
                @else
                  <img class="w-32 h-32 rounded-full mx-auto border-4 border-white shadow-md" src="{{ asset('uploads/' . $daftar_user->gambar) }}" alt="Profil">
                @endif
              </div>
              <h3 class="text-2xl font-bold">{{ $daftar_user->name }}</h3>
              <p class="text-blue-100 mt-1">Alumni</p>
              <div class="mt-4 inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-lg">
                <p class="text-white font-semibold">Angkatan <span class="font-bold">{{ $daftar_user->tahun_lulus }}</span></p>
              </div>
            </div>
            <div class="p-6">
              <div class="space-y-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-graduation-cap text-blue-600"></i>
                  </div>
                  <div>
                    <p class="text-sm text-gray-500">Program Studi</p>
                    <p class="font-medium">{{ optional($daftar_user->jurusan)->uraian ?? 'Tidak tersedia' }}</p>
                  </div>
                </div>
                
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-id-card text-blue-600"></i>
                  </div>
                  <div>
                    <p class="text-sm text-gray-500">NIM</p>
                    <p class="font-medium">{{ $daftar_user->nim }}</p>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-envelope text-green-600"></i>
                  </div>
                  <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium">{{ $daftar_user->email }}</p>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-phone text-purple-600"></i>
                  </div>
                  <div>
                    <p class="text-sm text-gray-500">Telepon</p>
                    <p class="font-medium">{{ $daftar_user->handphone }}</p>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                    <i class="fa fa-user text-amber-600"></i>
                  </div>
                  <div>
                    <p class="text-sm text-gray-500">Jenis Kelamin</p>
                    <p class="font-medium">{{ $daftar_user->jenis_kelamin }}</p>
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-map-marker-alt text-red-600"></i>
                  </div>
                  <div>
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="font-medium">{{ $daftar_user->alamat }}</p>
                  </div>
                </div>
              </div>
              <div class="mt-6 pt-4 border-t border-gray-100">
                <h4 class="text-lg font-semibold text-gray-800 mb-3">Informasi Tambahan</h4>
                <div class="space-y-3">
                  <div class="flex items-center justify-between">
                    <span class="text-gray-600">Tempat Lahir</span>
                    <span class="font-medium">{{ $daftar_user->tempat_lahir }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-gray-600">Tanggal Lahir</span>
                    <span class="font-medium">{{ $daftar_user->tanggal_lahir }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-gray-600">Agama</span>
                    <span class="font-medium">{{ $daftar_user->agama }}</span>
                  </div>
                </div>
              </div>
              <div class="mt-6 pt-4 border-t border-gray-100">
                <div class="text-sm text-gray-500">
                  <p>Alumni terdaftar sejak: {{ $daftar_user->created_at->format('d M Y') }}</p>
                  <p>Terakhir diperbarui: {{ $daftar_user->updated_at->diffForHumans() }}</p>
                </div>
              </div>
            </div>
          </div>
          <!-- Akhir Card Profil -->
        </div>
        
        <!-- Tab Content -->
        <div class="w-full md:w-2/3 px-3">
          <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="border-b">
              <ul class="flex">
                <li class="mr-1">
                  <a @click.prevent="activeTab = 'biodata'" class="inline-block px-6 py-4" :class="activeTab === 'biodata' ? 'text-blue-600 font-medium border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600 font-medium hover:border-b-2 hover:border-blue-600 transition-all'" href="#timeline">BIODATA</a>
                </li>
                <li class="mr-1">
                  <a @click.prevent="activeTab = 'akademik'" class="inline-block px-6 py-4" :class="activeTab === 'akademik' ? 'text-blue-600 font-medium border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600 font-medium hover:border-b-2 hover:border-blue-600 transition-all'" href="#settings">AKADEMIK</a>
                </li>
              </ul>
            </div>
            
            <div class="p-6">
              <!-- Tab Biodata -->
              <div x-show="activeTab === 'biodata'" x-cloak>
                <!-- Pendidikan -->
                <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                  <div class="p-5 border-b flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                      <i class="fas fa-graduation-cap text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Riwayat Pendidikan</h3>
                  </div>
                  <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                      <thead>
                        <tr class="bg-gray-50 border-b">
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">INSTANSI</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">LOKASI</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TAHUN LULUS</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($pendidikan as $data)
                        <tr class="hover:bg-gray-50 border-b border-gray-100">
                          <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                          <td class="py-3 px-4 text-sm font-medium">{{ $data->instansi }}</td>
                          <td class="py-3 px-4 text-sm">{{ $data->lokasi }}</td>
                          <td class="py-3 px-4 text-sm">{{ $data->tahun_lulus }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="4" class="py-5 text-center text-gray-500">Belum ada data pendidikan</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- Organisasi -->
                <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                  <div class="p-5 border-b flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-4">
                      <i class="fas fa-users text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Pengalaman Organisasi</h3>
                  </div>
                  <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                      <thead>
                        <tr class="bg-gray-50 border-b">
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">DESKRIPSI</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TAHUN</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($organisasi as $data)
                        <tr class="hover:bg-gray-50 border-b border-gray-100">
                          <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                          <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                          <td class="py-3 px-4 text-sm">{{ $data->tahun }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="3" class="py-5 text-center text-gray-500">Belum ada data organisasi</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>

                <!-- Pekerjaan -->
                <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                  <div class="p-5 border-b flex items-center">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-4">
                      <i class="fas fa-briefcase text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Pengalaman Kerja</h3>
                  </div>
                  <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                      <thead>
                        <tr class="bg-gray-50 border-b">
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">DESKRIPSI KERJA</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($pekerjaan as $data)
                        <tr class="hover:bg-gray-50 border-b border-gray-100">
                          <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                          <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="2" class="py-5 text-center text-gray-500">Belum ada data pekerjaan</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              
              <!-- Tab Akademik -->
              <div x-show="activeTab === 'akademik'" x-cloak>
                <!-- Penghargaan -->
                <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                  <div class="p-5 border-b flex items-center">
                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mr-4">
                      <i class="fas fa-award text-yellow-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Penghargaan</h3>
                  </div>
                  <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                      <thead>
                        <tr class="bg-gray-50 border-b">
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">DESKRIPSI</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TAHUN</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($harga as $data)
                        <tr class="hover:bg-gray-50 border-b border-gray-100">
                          <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                          <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                          <td class="py-3 px-4 text-sm">{{ $data->tahun }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="3" class="py-5 text-center text-gray-500">Belum ada data penghargaan</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
                
                <!-- Kemampuan & Keahlian -->
                <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                  <div class="p-5 border-b flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                      <i class="fas fa-star text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Kemampuan & Keahlian</h3>
                  </div>
                  <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                      <thead>
                        <tr class="bg-gray-50 border-b">
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">KEAHLIAN</th>
                          <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TINGKAT</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($kemampuan as $data)
                        <tr class="hover:bg-gray-50 border-b border-gray-100">
                          <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                          <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                          <td class="py-3 px-4 w-1/3">
                            <div class="flex items-center gap-3">
                              <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full skill-progress-bar" style="width: {{ $data->skala }}%"></div>
                              </div>
                              <span class="text-sm font-medium w-12">{{ $data->skala }}%</span>
                            </div>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="3" class="py-5 text-center text-gray-500">Belum ada data kemampuan</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
                
                <!-- Karya Tugas Akhir -->
                <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                  <div class="p-5 border-b flex items-center">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-4">
                      <i class="fas fa-book text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Karya Tugas Akhir</h3>
                  </div>
                  <div class="p-5">
                    <div class="bg-gray-50 p-4 rounded-lg">
                      <h4 class="font-medium text-lg mb-2">Judul:</h4>
                      <p class="text-gray-700">{{ $daftar_user->karya ?? 'Tidak ada informasi karya tugas akhir' }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  // Script untuk animasi progress bar kemampuan
  document.addEventListener('DOMContentLoaded', function() {
    // Tambahkan delay kecil sebelum animasi
    setTimeout(function() {
      // Dapatkan semua elemen progress bar
      var progressBars = document.querySelectorAll('.skill-progress-bar');
      
      // Untuk setiap bar, setel width awal ke 0, lalu animasikan ke nilai yang sebenarnya
      progressBars.forEach(function(bar) {
        var targetWidth = bar.style.width;
        bar.style.width = '0%';
        
        setTimeout(function() {
          bar.style.width = targetWidth;
        }, 300);
      });
    }, 500);
  });
</script>
@endsection

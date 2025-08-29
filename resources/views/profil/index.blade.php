    @extends('layouts/backend')
    @section('title','Profil Anda')

    <style>
      [x-cloak] { display: none !important; }
    </style>

    <!-- Script untuk SweetAlert konfirmasi hapus -->
    <script>
      window.konfirmasiHapus = function(url) {
        Swal.fire({
          title: 'Konfirmasi Hapus',
          text: "Apakah Anda yakin ingin menghapus data ini?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            // Tambah parameter success=delete ke URL untuk deteksi
            const separator = url.includes('?') ? '&' : '?';
            window.location.href = url + separator + 'success=delete';
          }
        });
      }
    </script>

    @section('content-header')
    <section class="content-header">
      <div class="container mx-auto">
        <div class="mb-6">
          <h1 class="text-3xl font-bold text-gray-800">Profil Alumni</h1>
          <p class="text-gray-600">Kelola data dan informasi profil Anda</p>
        </div>
      </div>
    </section>
    <!-- Isi Profil -->
    <div x-data="{
      showPendidikanModal: false,
      showOrganisasiModal: false,
      showPekerjaanModal: false,
      showKemampuanModal: false,
      showPenghargaanModal: false
    }">
    <section class="content">
      <div class="container mx-auto">
        <div class="flex flex-wrap -mx-3">
          <div class="w-full md:w-1/3 px-3 mb-6">

          <!-- Card Profil -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden transform transition duration-300 hover:shadow-xl">
              <div class="p-6">
                <div class="text-center">
                @if(Auth()->user()->gambar==null)
                  <img class="w-32 h-32 rounded-full mx-auto border-4 border-blue-100 shadow-md" src="{{ url('wp-upload/admin.png') }}" alt="Profil">
                @else
                <img class="w-32 h-32 rounded-full mx-auto border-4 border-blue-100 shadow-md" src="{{ asset('uploads/' . Auth::user()->gambar) }}" alt="">
               
                @endif
                </div>
                <h3 class="text-center text-xl font-bold mt-4 text-gray-800">{{Auth::user()->name}}</h3>
                <p class="text-center text-gray-500 text-sm mb-4">Alumni</p>
                <div class="flex justify-center">
                  <div class="px-4 py-2 bg-blue-50 rounded-lg">
                    <p class="text-blue-800 font-semibold text-sm">Angkatan <span class="font-bold">{{ Auth::user()->tahun_lulus }}</span></p>
                  </div>
                </div>
              </div>
            </div>

          <!-- Akhir Card Profil -->

            <!-- About Me Box -->
            <div class="bg-white shadow-lg rounded-xl mt-6 transform transition duration-300 hover:shadow-xl">
              <div class="p-6">
                <h3 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Biodata</h3>
                <div class="space-y-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                      <i class="fa fa-laptop text-blue-600"></i>
                  </div>
                  <div>
                      <p class="text-sm text-gray-500">Email</p>
                      <p class="font-medium">{{ Auth::user()->email }}</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                      <i class="fa fa-phone text-green-600"></i>
                  </div>
                  <div>
                      <p class="text-sm text-gray-500">Telepon</p>
                      <p class="font-medium">{{ Auth::user()->handphone }}</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                      <i class="fa fa-user-secret text-purple-600"></i>
                  </div>
                  <div>
                      <p class="text-sm text-gray-500">Jenis Kelamin</p>
                      <p class="font-medium">{{ Auth::user()->jenis_kelamin }}</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                      <i class="fas fa-map-marker-alt text-red-600"></i>
                  </div>
                  <div>
                      <p class="text-sm text-gray-500">Alamat</p>
                      <p class="font-medium">{{ Auth::user()->alamat }}</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                      <i class="fa fa-clock text-amber-600"></i>
                  </div>
                  <div>
                      <p class="text-sm text-gray-500">Tanggal Lahir</p>
                      <p class="font-medium">{{ Auth::user()->tanggal_lahir }}</p>
                    </div>
                  </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                  <div class="text-sm text-gray-500">
                    <p>Terdaftar sejak: {{ Auth::user()->created_at }}</p>
                    <p>Terakhir diperbarui: {{ Auth::user()->updated_at }}</p>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="w-full md:w-2/3 px-3">
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">
              <div class="border-b">
                <ul class="flex">
                  <li class="mr-1">
                    <a @click.prevent="activeTab = 'timeline'" class="inline-block px-6 py-4 text-blue-600 font-medium border-b-2 border-blue-600" href="#timeline">BIODATA</a>
                  </li>
                </ul>
              </div>
              <div class="p-6">
                <div id="timeline">
                  <!-- Awal Pendidikan -->
                  <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                    <div class="p-5 border-b flex justify-between items-center">
                      <h3 class="text-lg font-bold text-gray-800">Riwayat Pendidikan</h3>
                      <button @click="showPendidikanModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                        <i class="fa fa-plus mr-2"></i> Tambah
                      </button>
                    </div>
                    <div class="overflow-x-auto">
                      <table class="min-w-full bg-white">
                        <thead>
                          <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">INSTANSI</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">LOKASI</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TAHUN LULUS</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">AKSI</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($pendidikan as $data)
                          <tr class="hover:bg-gray-50 border-b border-gray-100">
                            <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 text-sm font-medium">{{ $data->instansi }}</td>
                            <td class="py-3 px-4 text-sm">{{ $data->lokasi }}</td>
                            <td class="py-3 px-4 text-sm">{{ $data->tahun_lulus }}</td>
                            <td class="py-3 px-4">
                              <a href="javascript:void(0)" class="inline-flex items-center justify-center w-8 h-8 bg-red-100 rounded-lg text-red-600 hover:bg-red-200 transition" onclick="konfirmasiHapus('{{ url('pendidikan/'.$data->id.'/delete') }}')">
                                <i class="fa fa-trash-alt"></i>
                              </a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    @if(count($pendidikan) == 0)
                    <div class="p-5 text-center text-gray-500">
                      <p>Belum ada data pendidikan</p>
                    </div>
                    @endif
                  </div>

                  <!-- Tabel Organisasi -->
                  <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                    <div class="p-5 border-b flex justify-between items-center">
                      <h3 class="text-lg font-bold text-gray-800">Pengalaman Organisasi</h3>
                      <button @click="showOrganisasiModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                        <i class="fa fa-plus mr-2"></i> Tambah
                      </button>
                    </div>
                    <div class="overflow-x-auto">
                      <table class="min-w-full bg-white">
                        <thead>
                          <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">DESKRIPSI</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TAHUN</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">AKSI</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($organisasi as $data)
                          <tr class="hover:bg-gray-50 border-b border-gray-100">
                            <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                            <td class="py-3 px-4 text-sm">{{ $data->tahun }}</td>
                            <td class="py-3 px-4">
                              <a href="javascript:void(0)" class="inline-flex items-center justify-center w-8 h-8 bg-red-100 rounded-lg text-red-600 hover:bg-red-200 transition" onclick="konfirmasiHapus('{{ url('organisasi/'.$data->id.'/delete') }}')">
                                <i class="fa fa-trash-alt"></i>
                              </a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    @if(count($organisasi) == 0)
                    <div class="p-5 text-center text-gray-500">
                      <p>Belum ada data organisasi</p>
                    </div>
                    @endif
                  </div>

                  <!-- Tabel Pekerjaan  -->
                  <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                    <div class="p-5 border-b flex justify-between items-center">
                      <h3 class="text-lg font-bold text-gray-800">Pengalaman Kerja</h3>
                      <button @click="showPekerjaanModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                        <i class="fa fa-plus mr-2"></i> Tambah
                      </button>
                    </div>
                    <div class="overflow-x-auto">
                      <table class="min-w-full bg-white">
                        <thead>
                          <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">DESKRIPSI KERJA</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">AKSI</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($pekerjaan as $data)
                          <tr class="hover:bg-gray-50 border-b border-gray-100">
                            <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                            <td class="py-3 px-4">
                              <a href="javascript:void(0)" class="inline-flex items-center justify-center w-8 h-8 bg-red-100 rounded-lg text-red-600 hover:bg-red-200 transition" onclick="konfirmasiHapus('{{ url('pekerjaan/'.$data->id.'/delete') }}')">
                                <i class="fa fa-trash-alt"></i>
                              </a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    @if(count($pekerjaan) == 0)
                    <div class="p-5 text-center text-gray-500">
                      <p>Belum ada data pekerjaan</p>
                    </div>
                    @endif
                  </div>

                  <!-- Penghargaan -->
                  <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                    <div class="p-5 border-b flex justify-between items-center">
                      <h3 class="text-lg font-bold text-gray-800">Penghargaan</h3>
                      <button @click="showPenghargaanModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                        <i class="fa fa-plus mr-2"></i> Tambah
                      </button>
                    </div>
                    <div class="overflow-x-auto">
                      <table class="min-w-full bg-white">
                        <thead>
                          <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">DESKRIPSI</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TAHUN</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">AKSI</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($harga as $data)
                          <tr class="hover:bg-gray-50 border-b border-gray-100">
                            <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                            <td class="py-3 px-4 text-sm">{{ $data->tahun }}</td>
                            <td class="py-3 px-4">
                              <a href="javascript:void(0)" class="inline-flex items-center justify-center w-8 h-8 bg-red-100 rounded-lg text-red-600 hover:bg-red-200 transition" onclick="konfirmasiHapus('{{ url('harga/'.$data->id.'/delete') }}')">
                                <i class="fa fa-trash-alt"></i>
                              </a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    @if(count($harga) == 0)
                    <div class="p-5 text-center text-gray-500">
                      <p>Belum ada data penghargaan</p>
                    </div>
                    @endif
                  </div>

                  <!-- Kemampuan -->
                  <div class="bg-white shadow rounded-xl mb-6 overflow-hidden border border-gray-100">
                    <div class="p-5 border-b flex justify-between items-center">
                      <h3 class="text-lg font-bold text-gray-800">Kemampuan & Keahlian</h3>
                      <button @click="showKemampuanModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center text-sm">
                        <i class="fa fa-plus mr-2"></i> Tambah
                      </button>
                    </div>
                    <div class="overflow-x-auto">
                      <table class="min-w-full bg-white">
                        <thead>
                          <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">#</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">KEAHLIAN</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">TINGKAT</th>
                            <th class="py-3 px-4 text-left font-semibold text-xs uppercase tracking-wider text-gray-600">AKSI</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($kemampuan as $data)
                          <tr class="hover:bg-gray-50 border-b border-gray-100">
                            <td class="py-3 px-4 text-sm">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 text-sm font-medium">{{ $data->uraian }}</td>
                            <td class="py-3 px-4 w-1/3">
                              <div class="flex items-center gap-3">
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                  <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $data->skala }}%"></div>
                                </div>
                                <span class="text-sm font-medium w-12">{{ $data->skala }}%</span>
                              </div>
                            </td>
                            <td class="py-3 px-4">
                              <a href="javascript:void(0)" class="inline-flex items-center justify-center w-8 h-8 bg-red-100 rounded-lg text-red-600 hover:bg-red-200 transition" onclick="konfirmasiHapus('{{ url('kemampuan/'.$data->id.'/delete') }}')">
                                <i class="fa fa-trash-alt"></i>
                              </a>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    @if(count($kemampuan) == 0)
                    <div class="p-5 text-center text-gray-500">
                      <p>Belum ada data kemampuan</p>
                    </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
            <!-- /.nav-tabs-custom -->
          </div>
        </div>
        <!-- /.row -->
      </div>
    </section>

    <!-- Modal Pendidikan dengan Alpine.js -->
    <div x-show="showPendidikanModal" class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showPendidikanModal = false">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
          <div class="bg-blue-600 px-4 py-3 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Riwayat Pendidikan</h3>
            <button @click="showPendidikanModal = false" class="text-white hover:text-gray-200 focus:outline-none">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              </button>
            </div>
          <form action="{{ url('/pendidikan') }}" method="POST">
                @csrf
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Instansi</label>
                <input type="text" name="nama" required value="{{ old('nama')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Nama Instansi">
                  </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Instansi</label>
                <input type="text" name="lokasi" required value="{{ old('lokasi')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Lokasi">
                  </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Lulus</label>
                <select name="tahun" required class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" id="lastNames">
                    <?php 
                      $year = date('Y');
                      $min = $year - 55;
                            $max = $year;
                      for( $i=$max; $i>=$min; $i-- ) {
                        echo '<option value='.$i.'>'.$i.'</option>';
                    }
                  ?>
                    </select>
                  </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 flex justify-end space-x-3">
              <button type="button" @click="showPendidikanModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                <i class="fa fa-reply mr-1"></i> Batal
              </button>
              <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fa fa-save mr-1"></i> Simpan
              </button>
            </div>
            </form>
          </div>
        </div>
    </div>

    <!-- Modal Organisasi dengan Alpine.js -->
    <div x-show="showOrganisasiModal" class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showOrganisasiModal = false">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
          <div class="bg-blue-600 px-4 py-3 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Pengalaman Organisasi</h3>
            <button @click="showOrganisasiModal = false" class="text-white hover:text-gray-200 focus:outline-none">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              </button>
            </div>
          <form action="{{ url('/organisasi') }}" method="POST">
                @csrf
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <input type="text" name="nama_organisasi" required value="{{ old('nama_organisasi')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Deskripsi Organisasi">
                  </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun / Periode</label>
                <input type="text" name="tahun_organisasi" required value="{{ old('tahun_organisasi')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Contoh: 2008 - 2020">
                  </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 flex justify-end space-x-3">
              <button type="button" @click="showOrganisasiModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                <i class="fa fa-reply mr-1"></i> Batal
              </button>
              <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fa fa-save mr-1"></i> Simpan
              </button>
            </div>
            </form>
          </div>
        </div>
    </div>

    <!-- Modal Pekerjaan dengan Alpine.js -->
    <div x-show="showPekerjaanModal" class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showPekerjaanModal = false">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
          <div class="bg-blue-600 px-4 py-3 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Riwayat Pekerjaan</h3>
            <button @click="showPekerjaanModal = false" class="text-white hover:text-gray-200 focus:outline-none">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              </button>
            </div>
          <form action="{{ url('/pekerjaan') }}" method="POST">
                @csrf
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kerja / Pengalaman Kerja</label>
                <input type="text" name="nama_pekerjaan" required value="{{ old('nama_pekerjaan')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Deskripsi Pekerjaan">
                  </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 flex justify-end space-x-3">
              <button type="button" @click="showPekerjaanModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                <i class="fa fa-reply mr-1"></i> Batal
              </button>
              <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fa fa-save mr-1"></i> Simpan
              </button>
            </div>
            </form>
          </div>
        </div>
    </div>

    <!-- Modal Kemampuan dengan Alpine.js -->
    <div x-show="showKemampuanModal" class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showKemampuanModal = false">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
          <div class="bg-blue-600 px-4 py-3 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Kemampuan / Skill</h3>
            <button @click="showKemampuanModal = false" class="text-white hover:text-gray-200 focus:outline-none">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              </button>
            </div>
          <form action="{{ url('/kemampuan') }}" method="POST">
                @csrf
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kemampuan / Skill</label>
                <input type="text" name="kemampuan" required value="{{ old('kemampuan')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Kemampuan Anda">
                  </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai (0-100)</label>
                <input type="number" name="skala" required min="0" max="100" value="{{ old('skala') }}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="0 - 100" x-ref="skalaInput" x-on:input="$refs.skalaBar.style.width = $event.target.value + '%'">
                <div class="mt-2">
                  <div class="w-full bg-gray-200 rounded-full h-2.5 mt-1 overflow-hidden">
                    <div class="bg-blue-600 h-2.5 rounded-full" x-ref="skalaBar" style="width: 0%"></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 flex justify-end space-x-3">
              <button type="button" @click="showKemampuanModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                <i class="fa fa-reply mr-1"></i> Batal
              </button>
              <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fa fa-save mr-1"></i> Simpan
              </button>
            </div>
            </form>
          </div>
        </div>
    </div>

    <!-- Modal Penghargaan dengan Alpine.js -->
    <div x-show="showPenghargaanModal" class="fixed inset-0 z-50 overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showPenghargaanModal = false">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
          <div class="bg-blue-600 px-4 py-3 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Penghargaan</h3>
            <button @click="showPenghargaanModal = false" class="text-white hover:text-gray-200 focus:outline-none">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              </button>
            </div>
          <form action="{{ url('/harga') }}" method="POST">
                @csrf
            <div class="p-6 space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Penghargaan</label>
                <input type="text" name="nama_penghargaan" required value="{{ old('nama_penghargaan')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Keterangan Penghargaan">
                  </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                <input type="text" name="tahun_penghargaan" required value="{{ old('tahun_penghargaan')}}" class="mt-1 block w-full px-4 py-3 text-base border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent placeholder-gray-400 transition duration-150 ease-in-out" placeholder="Tahun Penghargaan">
                  </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 flex justify-end space-x-3">
              <button type="button" @click="showPenghargaanModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                <i class="fa fa-reply mr-1"></i> Batal
              </button>
              <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fa fa-save mr-1"></i> Simpan
              </button>
            </div>
            </form>
          </div>
        </div>
    </div>

</section>
</div><!-- Akhir Alpine.js Container -->

    @endsection
    <!-- Footer Layout  -->
    @section('footer')

 

    <!-- Script untuk notifikasi hapus -->
    <script>
      // Deteksi notifikasi setelah halaman dimuat
      document.addEventListener('DOMContentLoaded', function() {
        // Cek apakah URL mengandung parameter success=delete
        const urlParams = new URLSearchParams(window.location.search);
        const successParam = urlParams.get('success');
        
        if (successParam === 'delete') {
          // Hapus parameter dari URL tanpa refresh halaman
          if (window.history && window.history.replaceState) {
            const newUrl = window.location.href.replace(/[?&]success=delete/, '');
            window.history.replaceState({}, document.title, newUrl);
          }
          
          // Tampilkan SweetAlert sukses
          Swal.fire({
            title: 'Berhasil',
            text: 'Data berhasil dihapus',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
          });
        }
        
        // Cek juga apakah ada toastr notifikasi (sebagai fallback)
        if (typeof toastr !== 'undefined') {
          setTimeout(function() {
            var toastrElements = document.querySelectorAll('.toast-message');
            if (toastrElements.length > 0) {
              for (var i = 0; i < toastrElements.length; i++) {
                var message = toastrElements[i].textContent || '';
                if (message.toLowerCase().includes('hapus')) {
                  // Hilangkan toastr asli
                  if (typeof toastr.clear === 'function') {
                    toastr.clear();
                  }
                  
                  // Tampilkan SweetAlert jika belum ditampilkan
                  if (successParam !== 'delete') {
                    Swal.fire({
                      title: 'Berhasil',
                      text: 'Data berhasil dihapus',
                      icon: 'success',
                      timer: 2000,
                      showConfirmButton: false
                    });
                  }
                  break;
                }
              }
            }
          }, 100);
        }
          });
      </script>

      @stop
      
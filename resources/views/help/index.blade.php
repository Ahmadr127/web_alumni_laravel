@extends('layouts/backend')
    @section('title','Master Route')
    @section('content-header')
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h3>Route</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ url('/home') }}">Home</a></li>
              <li class="breadcrumb-item active">Route</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
        <div class="col-md-12">
            <div class="card card-default">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-bullhorn"></i>
                 Manual
                </h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="callout callout-danger">
                  <h5>Route Front End</h5>

                  <p>
                    Route::get('/', 'NamaController@index');
                    <hr>
                    Route::get('beranda', 'NamaController@index');
                    <hr>
                    Route::get('/Daftar-Album', 'NamaController@album')->name('Daftar-Album');
                    <hr>
                  
                    Route::get('/blog', 'NamaController@berita')->name('publik.berita');
                    <hr>
                    Route::get('/page', 'NamaController@halaman');
                    <hr>
                    Route::get('/list-alumni', 'NamaController@anggota');
                    <hr>
                    Route::get('/login', 'NamaController@login');

                    <hr>
                    Route::get('/register', 'NamaController@register');
                   
                  </p>
                </div>
                
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Catatan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div id="accordion">
               
                  <div class="card card-primary">
                    <div class="card-header">
                      <h4 class="card-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="" aria-expanded="true">
                          PAGE
                        </a>
                      </h4>
                    </div>
                    <div id="collapseOne" class="panel-collapse in collapse show" style="">
                      <div class="card-body">
                        Untuk Menambahkan Page / Halaman Website klik di frontend
                        <hr>
                        Jika ditambahkan di navbar / menu, jangan lupa copy url ke textbox url di tambah menu
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection
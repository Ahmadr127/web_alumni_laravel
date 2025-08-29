<?php

Route::get('/', 'PublikController@index');
Route::get('beranda', 'PublikController@index');

Route::get('/Daftar-Album', 'PublikController@album')->name('Daftar-Album');
Route::get('detail-album/{listalbum}', 'PublikController@showalbum')->name('publik.showalbum');

Route::get('/blog', 'PublikController@berita')->name('publik.berita');
Route::get('blog/{berita}', 'PublikController@detailberita')->name('publik.detail');


Route::get('/page', 'PublikController@halaman');
Route::get('page/{laman}', 'PublikController@halaman');

Route::get('/list-alumni', 'PublikController@anggota');
Route::get('/survei', [App\Http\Controllers\PublikController::class, 'survei'])->name('survei.publik');
Route::get('/list-video', 'PublikController@video');

Route::get('list-alumni/{jurusan}', 'PublikController@showjurusan')->name('publik.anggota');

Route::get('detail-alumni/{listuser}', 'PublikController@showprofil')->name('publik.profil');

Auth::routes();

Auth::routes(['verify' => true]);

Route::group(['middleware' => ['auth', 'CheckRole:Admin']], function () {
	Route::resource('user','UserController');
	Route::get('/user/{id}/delete', 'UserController@destroy');
	Route::get('/show_user/{id}', 'UserdetailController@show');
	
	Route::get('/daftar-dosen/', 'UserController@daftar_dosen');
	Route::get('/daftar-tidak-aktif/', 'UserController@daftar_tidak_aktif');
	Route::resource('laman', 'LamanController');
	Route::get('/laman/{id}/delete', 'LamanController@destroy');
	Route::resource('setup', 'SetupController');
	Route::get('help', 'SetupController@help');
	Route::resource('slide','SlideController');
	Route::get('/slide/{id}/delete', 'SlideController@destroy');
	
	Route::resource('album','AlbumController');
	Route::get('/album/{id}/delete', 'AlbumController@destroy');
	
	Route::resource('kelompok', 'KelompokController');
	Route::get('/kelompok/{id}/delete', 'KelompokController@destroy');
	Route::resource('menu','MenuController');
	Route::get('/daftar-menu/', 'MenuController@daftar_menu');
	Route::get('/menu/{id}/delete', 'MenuController@hapus');
	Route::resource('jurusan','JurusanController');
	Route::get('/jurusan/{id}/delete', 'JurusanController@destroy');
	Route::resource('kategori', 'KategoriController');
	Route::get('/kategori/{id}/delete', 'KategoriController@destroy')->name('kategori.delete');
	Route::resource('berita', 'BeritaController');
	Route::get('/berita/{id}/delete', 'BeritaController@destroy');

	Route::get('/laporan-tahun', 'UserController@laporan_tahun');
	Route::get('/export_excel', 'UserController@export_excel');
	Route::post('/import_alumni', 'UserController@import_excel');

	Route::resource('survey', 'SurveyController')->except(['show']);
	Route::delete('/survey/{id}/delete', 'SurveyController@destroy')->name('survey.destroy');
	Route::post('/survey/{id}/update', 'SurveyController@update')->name('survey.update');
	Route::get('/survey/create', 'SurveyController@create')->name('survey.create');
	Route::post('/survey', 'SurveyController@store')->name('survey.store');
	Route::get('/survey/{id}/edit', 'SurveyController@edit')->name('survey.edit');
	Route::post('/survey/{id}/update', 'SurveyController@update')->name('survey.update');
	Route::get('/survey/{id_survey}/create-question', 'PertanyaanSurveyController@create')->name('pertanyaan-survey.create');
	Route::post('/pertanyaan-survey', 'PertanyaanSurveyController@store')->name('pertanyaan-survey.store');
	Route::put('/pertanyaan-survey/{id}', 'PertanyaanSurveyController@update')->name('pertanyaan-survey.update');
	Route::delete('/pertanyaan-survey/{id}', 'PertanyaanSurveyController@destroy')->name('pertanyaan-survey.destroy');
	Route::post('/pertanyaan-survey/update-batch', 'PertanyaanSurveyController@updateBatch')->name('pertanyaan-survey.update-batch');
	Route::get('/survey/{id}/questions', 'SurveyController@getQuestions')->name('survey.questions');

	Route::get('/hasil-survey', 'SurveyController@hasilSurvey')->name('survey.hasil');
	Route::get('/hasil-survey/{id}', 'SurveyController@detailHasilSurvey')->name('survey.hasil.detail');
	Route::get('/hasil-survey/export/{id}', 'SurveyController@exportHasilSurvey')->name('survey.hasil.export');
});

Route::group(['middleware' => ['auth', 'CheckRole:User,Admin']], function () {
	Route::resource('kategori', 'KategoriController');
	Route::get('/kategori/{id}/delete', 'KategoriController@destroy');
	Route::resource('berita', 'BeritaController');
	Route::get('/berita/{id}/delete', 'BeritaController@destroy');
	Route::resource('album','AlbumController');
	Route::get('/album/{id}/delete', 'AlbumController@destroy');
	
	Route::resource('user','UserController');
	Route::get('/user/{id}/delete', 'UserController@destroy');
	Route::get('/show_user/{id}', 'UserdetailController@show');


	Route::get('/daftar-alumni/', 'UserController@daftar_alumni');
	Route::resource('kelompok', 'KelompokController');
	Route::get('/kelompok/{id}/delete', 'KelompokController@destroy');

	Route::resource('kategori', 'KategoriController');
	Route::get('/kategori/{id}/delete', 'KategoriController@destroy');
	
	
	
	Route::resource('berita', 'BeritaController');
	Route::get('/berita/{id}/delete', 'BeritaController@destroy');

	Route::get('/laporan-tahun', 'UserController@laporan_tahun');
	Route::get('/export_excel', 'UserController@export_excel');
	Route::post('/import_alumni', 'UserController@import_excel');

	Route::resource('daftar-video','VideoController');
	Route::get('/daftar-video/{id}/delete', 'VideoController@destroy');

	Route::get('/isi-survey', 'SurveyController@isiSurvey')->name('survey.isi');
	Route::get('/survey/{id}/isi', 'SurveyController@showIsiSurvey')->name('survey.isi.show');
	Route::post('/survey/{id}/submit', 'SurveyController@submitJawaban')->name('survey.submit');
	Route::get('/riwayat-survey', 'SurveyController@riwayatSurvey')->name('survey.riwayat');

	// Jawaban Survey Routes
	Route::get('/survey/{id}/jawab', 'JawabanSurveyController@create')->name('jawaban.create');
	Route::post('/survey/{id}/jawab', 'JawabanSurveyController@store')->name('jawaban.store');
	Route::get('/survey/{id}/jawaban', 'JawabanSurveyController@show')->name('jawaban.show');
	Route::get('/jawaban-saya', 'JawabanSurveyController@index')->name('jawaban.index');
});

Route::group(['middleware' => ['auth', 'CheckRole:Admin,User,Alumni,Dosen,Tidak Aktif']], function () {

	Route::resource('profil', 'ProfilController');
	Route::post('/pendidikan', 'ProfilController@pendidikan');
	Route::get('/pendidikan/{id}/delete', 'ProfilController@hapus_pendidikan');
	Route::post('/organisasi', 'ProfilController@organisasi');
	Route::get('/organisasi/{id}/delete', 'ProfilController@hapus_organisasi');
	Route::post('/pekerjaan', 'ProfilController@pekerjaan');
	Route::get('/pekerjaan/{id}/delete', 'ProfilController@hapus_pekerjaan');
	Route::post('/kemampuan', 'ProfilController@kemampuan');
	Route::get('/kemampuan/{id}/delete', 'ProfilController@hapus_kemampuan');
	Route::post('/harga', 'ProfilController@harga');
	Route::get('/harga/{id}/delete', 'ProfilController@hapus_harga');
	Route::get('/show_user/{id}', 'UserdetailController@show');
	
});

Route::group(['middleware' => ['auth', 'CheckRole:Admin,User,Alumni,Dosen,Tidak Aktif']], function () {
	Route::resource('home','HomeController');
	Route::resource('users', 'UbahakunController');
	Route::resource('photo_profil', 'UbahgambarController');
	Route::resource('password', 'UbahpasswordController');

});

Route::post('/pertanyaan-survey', 'PertanyaanSurveyController@store')->name('pertanyaan-survey.store');
Route::put('/pertanyaan-survey/{id}', 'PertanyaanSurveyController@update')->name('pertanyaan-survey.update');
Route::delete('/pertanyaan-survey/{id}', 'PertanyaanSurveyController@destroy')->name('pertanyaan-survey.destroy');

// New route group that allows only User, Alumni and Dosen levels to access survey features
Route::middleware(['auth', 'CheckRole:User,Alumni,Dosen'])->group(function () {
    // Route untuk menampilkan daftar survey
    Route::get('/isi-survey', 'SurveyController@isiSurvey')->name('survey.isi');
    
    // Route untuk form pengisian survey
    Route::get('/survey/{id}/jawab', 'JawabanSurveyController@create')->name('jawaban.create');
    Route::post('/survey/{id}/jawab', 'JawabanSurveyController@store')->name('jawaban.store');
    
    // Route untuk riwayat
    Route::get('/riwayat-survey', 'JawabanSurveyController@riwayat')->name('jawaban.riwayat');
});

// Route untuk admin
Route::middleware(['auth', 'checkRole:Admin'])->group(function () {
    // ... route admin lainnya ...
});

// Route untuk user dan admin
Route::middleware(['auth', 'checkRole:User,Admin'])->group(function () {
    // ... route yang bisa diakses keduanya ...
});

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/survey/hasil/{id}/detail-json', [App\Http\Controllers\SurveyController::class, 'detailJson'])
        ->name('survey.hasil.detail.json');
});





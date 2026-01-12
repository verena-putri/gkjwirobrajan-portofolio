<?php

use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


use App\Http\Controllers\{
	BidangController,
	KomisiController,
	PersonaliaController,
	EvaluasiController,
	PemasukanController,
	TahunanController,
	MingguanController,
	KodeController,
	DetailKomisiController,
	TransaksiController,
	LaporanController,
	PepanthanController,
	WilayahController

};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Route::get('/komisi/detail/{id}', [KomisiController::class,'showDetail'])->name('detail_komisi');



Route::get('virtual-reality', function () {
	return view('virtual-reality');
})->name('virtual-reality');

Route::get('static-sign-in', function () {
	return view('static-sign-in');
})->name('sign-in');

Route::get('static-sign-up', function () {
	return view('static-sign-up');
})->name('sign-up');
Route::get('/logout', [SessionsController::class, 'destroy']);
Route::get('/user-profile', [InfoUserController::class, 'create']);
Route::post('/user-profile', [InfoUserController::class, 'store']);
Route::get('/login', function () {
	return view('dashboard');
})->name('sign-up');

Route::group(['middleware' => 'role:0'], function () {
	// $userRole = Auth::user();
	// dd($userRole);

	// if ($userRole === 0) {
		// Laporan
		Route::get('/main', [HomeController::class, 'home']);
		Route::get('home', function () {
			return view('dashboard');
		})->name('home');
		Route::get('/download/{tahun_laporan}', [LaporanController::class, 'downloadLaporan'])->name('download');

		// Index
		Route::get('/bidang', [BidangController::class, 'index'])->name('bidang');
		Route::get('/komisi', [KomisiController::class, 'index'])->name('komisi');
		Route::get('/personalia', [PersonaliaController::class, 'index'])->name('personalia');
		Route::get('/evaluasi', [EvaluasiController::class, 'index'])->name('evaluasi');
		Route::get('/keuangan', [PemasukanController::class, 'index'])->name('keuangan');
		Route::get('/kode', [KodeController::class, 'index'])->name('kode');
		Route::get('/detail',[DetailKomisiController::class,'index'])->name('detail');
		Route::get('/pepanthan',[PepanthanController::class,'index'])->name('pepanthan');
		Route::get('/wilayah',[WilayahController::class,'index'])->name('wilayah');



		// Create

		//RABG
		Route::get('/keuangan/tambah', [PemasukanController::class, 'tambah'])->name('tambah.pemasukan');
		Route::post('/keuangan/simpan', [PemasukanController::class, 'simpan'])->name('simpan.pemasukan');
		//Transaksi
		Route::get('transaksi_keuangan/tambah',[PemasukanController::class,'tambahTransaksi'])->name('add.trpemasukan');
		Route::post('transaksi_keuangan/simpan',[PemasukanController::class,'saveTransaksi'])->name('save.trpemasukan');

		// Kode
		Route::get('/kode/tambah', [KodeController::class, 'tambah'])->name('tambah.kode');
		Route::post('/kode/simpan', [KodeController::class, 'simpan'])->name('simpan.kode');

		// Bidang
		Route::get('/bidang/tambah', [BidangController::class, 'tambah'])->name('tambah.bidang');
		Route::post('/bidang/simpan', [BidangController::class, 'simpan'])->name('simpan.bidang');

		// Komisi
		Route::get('/komisi/tambah', [KomisiController::class, 'tambah'])->name('tambah.komisi');
		Route::post('/komisi/simpan', [KomisiController::class, 'simpan'])->name('simpan.komisi');

		// Personalia
		Route::get('/personalia/tambah', [PersonaliaController::class, 'tambah'])->name('tambah.personalia');
		Route::post('/personalia/simpan', [PersonaliaController::class, 'simpan'])->name('simpan.personalia');

		// Evaluasi
		Route::get('/evaluasi/tambah', [EvaluasiController::class, 'tambah'])->name('tambah.evaluasi');
		Route::post('/evaluasi/simpan', [EvaluasiController::class, 'simpan'])->name('simpan.evaluasi');

		// Pepanthan
		Route::get('pepanthan/tambah',[PepanthanController::class,'tambah'])->name('pepanthan.tambah');
		Route::post('pepanthan/simpan',[PepanthanController::class,'simpan'])->name('pepanthan.simpan');

		// Personalia Pepanthan
		Route::get('pepanthan/personalia',[PepanthanController::class,'tambahPersonalia'])->name('pepanthan.personalia');
		Route::post('pepanthan/personalia/simpan',[PepanthanController::class,'simpanPersonalia'])->name('pepanthan.personalia.simpan');

		// Rencana Realisasi Pepanthan
		Route::get('pepanthan/rencanarealisasitambah',[PepanthanController::class,'tambahRera'])->name('pepanthan.rencanarealisasi');
		Route::post('pepanthan/saverencanarealisasi',[PepanthanController::class,'saveRera'])->name('pepanthan.rencanarealiasi.simpan');

		Route::get('pepanthan/evaluasi',[PepanthanController::class,'tambahEvaluasi'])->name('pepanthan.evaluasi');
		Route::post('pepanthan/simpanEvaluasi',[PepanthanController::class,'simpanEvaluasi'])->name('pepanthan.evaluasi.simpan');

		// Wilayah
		Route::get('wilayah/tambah',[WilayahController::class,'addWilayah'])->name('wilayah.tambah');
		Route::post('wilayah/save',[WilayahController::class,'saveWilayah'])->name('wilayah.save');
		


		
		// JS GET
		Route::get('/get-komisi-name/{id}', [PemasukanController::class, 'getKomisiName'])->name('getKomisiName');
		Route::get('/get-kode-anggaran', [PemasukanController::class,'getKodeAnggaran'])->name('getKodeAnggaran');
		Route::get('/get-data-by-kode', [PemasukanController::class, 'getDataByKode'])->name('getDataKode');
		Route::get('/get-data-kode', [PemasukanController::class, 'getKode'])->name('getKode');
		Route::get('/get-kode', [PemasukanController::class, 'getKodeForAnggaran'])->name('getKodeForAnggaran');


		Route::get('/get-jumlah-masuk-keluar', [PemasukanController::class,'getJumlahMasukKeluar'])->name('getJumlahMasukKeluar');
		Route::group(['prefix'=>'api'], function(){
			Route::get('/bidang', [BidangController::class, 'indextable'])->name('api.bidang');
			Route::get('/komisi', [KomisiController::class, 'indextable'])->name('api.komisi');
			Route::get('/personalia',[PersonaliaController::class,'indextable'])->name('api.personalia');
			Route::get('/evaluasi',[EvaluasiController::class,'indextable'])->name('api.evaluasi');
			Route::get('/keuangan/detail', [PemasukanController::class, 'indexApi'])->name('api.pemasukan');
			Route::get('/keuangan/transaksi',[PemasukanController::class,'transaksiApi'])->name('api.transaksi');
			Route::get('/filter/tahunan',[TahunanController::class,'tahunanApi'])->name('api.tahunan');
			Route::get('/filter/mingguan',[MingguanController::class,'laporan'])->name('api.weekly');
			Route::get('/kode',[KodeController::class,'indextable'])->name('api.kode');
			Route::get('/detail/komisi',[DetailKomisiController::class,'indextable'])->name('api.detail.komisi');
			Route::get('/pepanthan',[PepanthanController::class,'indexAPI'])->name('api.index.pepanthan');
			Route::get('/personaliaPepanthan',[PepanthanController::class,'indexPersonaliaAPI'])->name('api.pepanthan.personalia');
			Route::get('/rencanarealisasiPepanthan',[PepanthanController::class,'indexRencanaRealisasiAPI'])->name('api.pepanthan.rencanarealisasi');
			Route::get('/evaluasiPepanthan',[PepanthanController::class,'indexEvaluasiAPI'])->name('api.pepanthan.evaluasi');
			Route::get('/wilayah',[WilayahController::class,'indextable'])->name('api.wilayah');


		});
		// Edit & Hapus

		// Transaksi
		Route::get('transaksi_keuangan/{id}',[TransaksiController::class,'edit'])->name('edit.transaksi');
		Route::post('transaksi_keuangan/update',[TransaksiController::class,'update'])->name('submit.trpemasukan');
		Route::get('/transaksi/delete/{id}', [PemasukanController::class, 'delete'])->name('delete.pemasukan');


		// Kode
		Route::get('/kode/{encryptedId}', [KodeController::class, 'edit'])->name('edit.kode');
		Route::post('/kode/update', [KodeController::class, 'update'])->name('update.kode');
		Route::get('/kode/delete/{encryptedId}', [KodeController::class, 'delete'])->name('delete.kode');

		// Bidang
		Route::get('/bidang/{encryptedId}', [BidangController::class, 'edit'])->name('edit.bidang');
		Route::post('/bidang/update', [BidangController::class, 'update'])->name('update.bidang');
		Route::get('/bidang/delete/{encryptedId}', [BidangController::class, 'delete'])->name('delete.bidang');

		// Komisi
		Route::get('/komisi/{encryptedId}', [KomisiController::class, 'edit'])->name('edit.komisi');
		Route::post('/komisi/update', [KomisiController::class, 'update'])->name('update.komisi');
		Route::get('/komisi/delete/{encryptedId}', [KomisiController::class, 'delete'])->name('delete.komisi');

		// Personalia
		Route::get('/personalia/{encryptedId}', [PersonaliaController::class, 'edit'])->name('edit.personalia');
		Route::post('/personalia/update', [PersonaliaController::class, 'update'])->name('update.personalia');
		Route::get('/personalia/delete/{encryptedId}', [PersonaliaController::class, 'delete'])->name('delete.personalia');

		// Evaluasi
		Route::get('/evaluasi/{encryptedId}', [EvaluasiController::class, 'edit'])->name('edit.evaluasi');
		Route::post('/evaluasi/update', [EvaluasiController::class, 'update'])->name('update.evaluasi');
		Route::get('/evaluasi/delete/{id}', [EvaluasiController::class, 'delete'])->name('delete.evaluasi');

		// Pepanthan
		Route::get('pepanthan/{encryptedId}',[PepanthanController::class,'edit'])->name('pepanthan.edit');
		Route::post('pepanthan/update',[PepanthanController::class,'save'])->name('pepanthan.save');
		Route::get('pepanthan/delete/{id}',[PepanthanController::class,'hapus'])->name('pepanthan.hapus');

		// Personalia Pepanthan
		Route::get('personalia-pepanthan/{encryptedId}',[PepanthanController::class,'editPersonalia'])->name('personalia.pepanthan');
		Route::post('personalia-pepanthan/update',[PepanthanController::class,'savePersonalia'])->name('personalia.pepathanSave');
		Route::get('personalia-pepanthan/delete/{id}',[PepanthanController::class,'hapusPersonalia'])->name('personalia.pepanthanHapus');

		// Rencana Realisasi Pepanthan
		Route::get('rencana-realisasi-pepanthan/{encryptedId}',[PepanthanController::class,'editRera'])->name('rencanarealisasi.pepanthanAdd');
		Route::post('rencana-realisasi-pepanthan/update',[PepanthanController::class,'updateRera'])->name('rencanarealisasi.pepathanSave');
		Route::get('rencana-realisasi-pepanthan/delete/{id}',[PepanthanController::class,'hapusRencanaRealisasi'])->name('rencanarealisasi.pepanthanHapus');

		// Evaluasi
		Route::get('evaluasi-pepanthan/{encryptedId}',[PepanthanController::class,'editEvaluasi'])->name('evaluasi.pepanthanEdit');
		Route::post('evaluasi-pepanthan/update',[PepanthanController::class,'updateEvaluasi'])->name('evaluasi.pepathanSave');
		Route::get('evaluasi-pepanthan/delete/{id}',[PepanthanController::class,'hapusEvaluasi'])->name('evaluasi.pepanthanHapus');

		// Wilayah
		Route::get('wilayah/{encryptedId}',[WilayahController::class,'editWilayah'])->name('edit.wilayah');
		Route::post('wilayah/update',[WilayahController::class,'simpanWilayah'])->name('simpan.wilayah');
		Route::get('wilayah/delete/{id}',[WilayahController::class,'deleteWilayah'])->name('wilayah.delete');



		// RABG
		Route::get('rabg/{encryptedId}',[PemasukanController::class,'editRABG'])->name('edit.rabg');
		Route::get('tabg/update',[Pemasukancontroller::class,'updateRABG'])->name('update.rabg');

		
	// }

		
	
	// elseif ($userRole !== 0) {

		// $id = $userRole;
	// }

});

Route::group(['middleware' => 'role:28'], function () {
	$id = 28;
    Route::get('/', [KomisiController::class, 'showDetail'])->defaults('id', $id)->name('detail_komisi');
	Route::get('/komisi/transaksi/{id}', [KomisiController::class, 'tambahDetail'])->name('tambah.komisi.transaksi');
	Route::post('/komisi/transaksi/update', [KomisiController::class, 'simpanDetailTransaksi'])->name('simpan.komisi.transaksi');

});



Route::get('billing', function () {
	return view('billing');
})->name('billing');

Route::get('profile', function () {
	return view('profile');
})->name('profile');

Route::get('rtl', function () {
	return view('rtl');
})->name('rtl');

Route::get('user-management', function () {
	return view('laravel-examples/user-management');
})->name('user-management');







Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [RegisterController::class, 'create']);
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [SessionsController::class, 'create']);
    Route::post('/session', [SessionsController::class, 'store']);
	Route::get('/login/forgot-password', [ResetController::class, 'create']);
	Route::post('/forgot-password', [ResetController::class, 'sendEmail']);
	Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
	Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');

});

Route::get('/', function () {
    return view('session/login-session');
})->name('login');
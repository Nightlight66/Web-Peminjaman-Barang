<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\registerController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\SuperadminController;
use App\Http\Controllers\PegawaiController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('login.login');
})->middleware('guest');

Route::get('/register', function () {
    return view('register.register');
});

Route::get('/login', function () {
    return view('login.login');
})->middleware('guest');

Route::get('/dashboard', function () {
    return view('dashboard.dashboard');
})->middleware('auth');

Route::get('/tambah', function () {
    return view('dashboard.tambah');
})->middleware('auth');

Route::get('/edit', function () {
    return view('dashboard.edit');
})->middleware('auth');

Route::get('/post', function () {
    return view('dashboard.post');
});

Route::get('/datapinjam', function () {
    return view('peminjaman.datapinjam');
});

Route::get('/editpinjam', function () {
    return view('peminjaman.editpinjam');
})->middleware('auth');

Route::get('/userdash', function () {
    return view('user.userdash');
});
Route::get('/userpinjam', function () {
    return view('user.userpinjam');
})->middleware('auth');


//  jika user belum login
Route::group(['middleware' => 'guest'], function() {
    Route::get('/', [AuthController::class, 'login'])->name('login')->middleware('guest');
    Route::post('/', [AuthController::class, 'dologin'])->middleware('guest');
});

// untuk superadmin dan pegawai
Route::group(['middleware' => ['auth', 'checkrole:1,2']], function() {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/redirect', [RedirectController::class, 'cek']);
});


// untuk superadmin
Route::group(['middleware' => ['auth', 'checkrole:1']], function() {
    Route::get('/dashboard', [SuperadminController::class, 'index']);
});

// untuk pegawai
Route::group(['middleware' => ['auth', 'checkrole:2']], function() {
    Route::get('/user', [PegawaiController::class, 'index']);

});

//register
Route::get('/register', [registerController::class,'create']);
Route::get('/register', [registerController::class,'show']);
Route::post('/register', [registerController::class,'store']);

//tampil data dari controller
Route::get('/dashboard', [PostController::class,'index'])->middleware('auth');
Route::get('/post', [PostController::class,'indexi'])->middleware('auth');
Route::get('/datapinjam', [PinjamController::class,'pinjam'])->middleware('auth');
Route::get('/user', [PinjamController::class,'index'])->middleware('auth');
Route::get('/userdash', [PinjamController::class,'index'])->middleware('auth');

//hapus data
Route::delete('/post/{id}', [PostController::class,'destroy']);
Route::delete('/datapinjam/{id}', [PinjamController::class,'destroyy']);

//edit data
Route::get('/post/{id}/edit', [PostController::class,'edit']);
Route::put('/post/{id}', [PostController::class,'update']);
Route::post('/dashboard', [PostController::class, 'store'])->name('dashboard.post');

Route::get('/datapinjam/{id}/edit', [PinjamController::class,'edit']);
Route::put('/datapinjam/{id}', [PinjamController::class,'update']);

//tambah data
Route::get('/tambah', [PostController::class,'create'])->middleware('auth');
Route::post('/dashboard', [PostController::class,'store']);

Route::get('/userdash/{id}/edit', [PinjamController::class,'userpinjam']);
Route::post('/userdash', [PinjamController::class,'store']);
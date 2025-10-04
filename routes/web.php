<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UserController;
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

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/admin', function () {
//     return view('admin.home');
// });
// Route::get('/login', function () {
//     return view('auth.login');
// });

// Route::group(['middleware' => 'guest'], function () {
//     // Route::get('/register', [AuthController::class, 'register'])->name('register');
//     // Route::post('/register', [AuthController::class, 'registerPost'])->name('register');
//     Route::get('/', [LoginController::class, 'login'])->name('login');
//     Route::post('/postlogin', [LoginController::class, 'postlogin'])->name('postlogin');
    
    

// });
Route::get('/register', [LoginController::class, 'register'])->name('register');
Route::post('/register', [LoginController::class, 'registerPost'])->name('register');
Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/postlogin', [LoginController::class, 'postlogin'])->name('postlogin');

Route::middleware('auth')->group(function () {
    Route::get('/user/home', function () {
        return view('user.home');
    })->name('user.home');

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// Route::get('/admin/kategoris', function () {
//     return view('admin.kategoris.index');
// });
Route::resource('kategoris', KategoriController::class);
// Route::resource('bukus', BukuController::class);
Route::resource('bukus', BukuController::class);
// Route::delete('/admin/kategoris/{id_kategori}', [KategoriController::class, 'destroy'])->name('kategoris.destroy');
// Route::delete('/admin/kategoris/{id}', [KategoriController::class, 'destroy'])->name('kategoris.destroy');

// Route::get('/admin/daftarBuku', function () {
//     return view('admin.daftarBuku.index');
// });
// Route::get('/users', [UserController::class, 'index'])->name('users.index');
// Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
// use App\Http\Controllers\UserController;

Route::resource('/admin/users', UserController::class)->names([
    'index' => 'users.index',
    'create' => 'users.create',
    'store' => 'users.store',
    'show' => 'users.show',
    'edit' => 'users.edit',
    'update' => 'users.update',
    'destroy' => 'users.destroy'
]);





// Route::get('/admin/daftarAnggota', function () {
//     return view('admin.daftarAnggota');
// });
Route::get('/admin/daftarPeminjaman', function () {
    return view('admin.daftarPeminjaman.daftarPeminjaman');
});
Route::get('/admin/profil', function () {
    return view('admin.profil');
});

// use App\Http\Controllers\KategoriController;

// Route::resource('kategoris', KategoriController::class);





// use App\Http\Controllers\KategoriController;

// Route::prefix('admin')->group(function () {
//     Route::resource('kategoris', KategoriController::class);
// });

// use App\Http\Controllers\KategoriController;




// Route::post('/kategori', [LoginController::class, 'kategori'])->name('kategori');
// Route::get('/user/user', function () {
//     return view('user.user');
// })->middleware('auth');

// Route::get('/admin/admin', function () {
//     return view('admin.admin');
// })->middleware('auth');

// Route::delete('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route::get('/login', function () {
//     return view('auth.login');
// });
// Route::post('/postlogin', 'LoginController@postlogin')->name('postlogin');
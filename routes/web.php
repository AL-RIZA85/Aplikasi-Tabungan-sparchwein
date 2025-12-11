<?php

use App\Http\Controllers\SavingGoalController;
use App\Http\Controllers\SavingTransactionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// route untuk halaman beranda
Route::get('/', function () {
    return view('index');
})->name('index');

//route untuk halaman login dan register sing up
Route::get('/auth', function () {
    return view('auth.form');
})->name('auth');

// route untuk log out
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

//route untuk menampilkan blog
Route::get('/blog', function () {
    return view('blog.index');
})->name('blog.index');

// route untuk menampilkan tutorial
Route::get('/tutorial', function () {
    return view('tutorial.index');
})->name('tutorial.index');


//menambahkan awalan pada semua url route di dalam grup
// Middleware isGues untuk membatasi akses ketika dia belum login

// method POST untuk mengirim data ke server untuk dibuat / disimpan
// method GET untuk menampilkan halaman atau mengambil data tanpa mengubah apapapun di database

// guest/belum login
Route::middleware('IsGuest')->group(function () {

    //route untuk menampilkan halaman auth tetapi di bagian sign up dan yg open_signup itu untuk menampilkan halaman auth dengan form signupnya
    Route::get('/signup', function () {
        return redirect()->route('auth')->with('open_signup', true);
    })->name('signup');

    //route register untuk memproses registrasi user
    Route::post('/register', [UserController::class, 'register'])->name('register.post');
    //route login untuk memproses login user
    Route::post('/login', [UserController::class, 'login'])->name('login.post');
});

// Middleware is admin untuk membatasi akses selain admin
// {id} adalah parameter dinamis untuk menandakan
//method PATCH untuk mengubah sebagian data dari resource yg sudah ada
//method PUT utk mengirim data yg udah di ubah ke server agar database diperbarui
// admin
Route::middleware('IsAdmin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // route untuk menampilkan halaman yg berisi data yg sudah di hapus di dasboard
    Route::get('/deleted-users', [AdminController::class, 'deletedUser'])->name('user.deleted');

    // route untuk mengahpus data tetapi tidak benar benar di hapus hanya soft delete, menghapus {id}
    Route::delete('/user/{id}/delete', [AdminController::class, 'deleteUser'])->name('user.delete');

    // Route untuk menghapus data secara permanen
    Route::delete('/user/{id}/force-delete', [AdminController::class, 'forceDeleteUser'])->name('user.force_delete');

    // Route untuk mengembalikan user yg sudah di hapus menggunakan method patch
    Route::patch('/user/{id}/restore', [AdminController::class, 'restoreUser'])->name('user.restore');


    // route untuk mengubah status akun user
    Route::patch('/user/{id}/block', [AdminController::class, 'blockUser'])->name('user.block');
    Route::patch('/user/{id}/unblock', [AdminController::class, 'unblockUser'])->name('user.unblock');

    // route untuk menampilakan daftar tabungan yg menampilkan goal dan transaksi user
    Route::get('/user/{id}/saving', [AdminController::class, 'userSaving'])->name('user.saving');
    Route::get('/goal/{id}/transactions', [AdminController::class, 'goalTransactions'])->name('goal.transactions');
    



    // CRUD Event tanpa relasi
    // route untuk menampilkan event
    Route::get('events', [EventController::class, 'index'])->name('event.index');
    // route unuk menampilkan halaman untuk membuat event
    Route::get('events/create', [EventController::class, 'create'])->name('event.create');
    //route untuk menyimpan data baru yg dikirim di form create
    Route::post('events/store', [EventController::class, 'store'])->name('event.store');
    //route untuk menampilkan halaman  form edit event sebelum di update {id} utk id event yg ingin di edit
    Route::get('events/{id}/edit', [EventController::class, 'edit'])->name('event.edit');
    //route untuk menyimpan perubahan event setelah user mengedit datanya
    Route::put('events/{id}', [EventController::class, 'update'])->name('event.update');
    //route untuk menghapus event
    Route::delete('events/{id}', [EventController::class, 'destroy'])->name('event.delete');


});




//middleware isUser untuk membatasi akses agar hanya user yg bisa akses
// user
Route::middleware('IsUser')->group(function () {
    Route::prefix('savingGoals')->name('savingGoals.')->group(function () {

        //untuk menampilkan halaman index yg di folder savingGoal
        Route::get('/', [SavingGoalController::class, 'index'])->name('index');
        // route untuk menyimpan data tabungan baru ke data base menggunakan method post yg berfungsi utk menyimpan data yg akan di kirim
        Route::post('/store', [SavingGoalController::class, 'store'])->name('store');
        //untuk menampilkan halaman calculator yg sudah di batasi akses oleh middleware
        Route::get('/calculator', function () {
            return view('savingGoals.calculator.index');
        })->name('calculator');
        // route untuk menampilkan melihat estimasi tabunngan berdasarkan id
        Route::get('/{id}/estimate', [SavingGoalController::class, 'estimate'])->name('estimate');

        // route untuk menampilkan halaman detail dan update transaksi dari tabungan
        Route::get('/{goal}/savingUpdate', [SavingTransactionController::class, 'savingUpdate'])->name('savingUpdate');


        // Route untuk memproses dan menyimpan setoran  baru ke tabungan
        Route::post('/{goal}/transaction', [SavingTransactionController::class, 'store'])->name('transaction.store');

        // route untuk menampilkan form edit tabungan agar user bisa mengubah datanya
        Route::get('/edit/{id}', [SavingGoalController::class, 'edit'])->name('edit');

        //route untuk memproses perubahan yang dikirim dari form edit dan menyimpan update ke database
        Route::put('/update/{id}', [SavingGoalController::class, 'update'])->name('update');

        // route untuk menghapus tabungan
        Route::delete('/delete/{id}', [SavingGoalController::class, 'destroy'])->name('delete');


        // route untuk  Export Excel
        Route::get('/{goal}/export', [SavingTransactionController::class, 'export'])->name('export');
        Route::get('/{goal}/pdf', [SavingTransactionController::class, 'pdf'])->name('pdf');

        // route untukchart js
        Route::get('/{goal}/chart', [SavingTransactionController::class, 'chart'])->name('chart');

    });
});

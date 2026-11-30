<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::post('/', [WelcomeController::class, 'CreateTransaction'])->name('transaction');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalCategories = \App\Models\Category::count();
        $totalTransactions = \App\Models\Transaction::count();
        $totalRevenue = \App\Models\Transaction::sum('harga');
        $recentTransactions = \App\Models\Transaction::latest()->take(5)->get();

        return view('dashboard', compact('totalCategories', 'totalTransactions', 'totalRevenue', 'recentTransactions'));
    })->name('dashboard');
    Route::get('/category', [CategoryController::class, 'index']);
    Route::get('/category/tambah', [CategoryController::class, 'create']);
    Route::post('/category/store', [CategoryController::class, 'store']);
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit']);
    Route::put('/category/update/{id}', [CategoryController::class, 'update']);
    Route::get('/category/hapus/{id}', [CategoryController::class, 'delete']);
    Route::get('/category/destroy/{id}', [CategoryController::class, 'destroy']);
    Route::get('/transaksi', [TransactionController::class, 'index']);
    Route::get('/transaksi/cetak', [TransactionController::class, 'cetak'])->name('transaksi.cetak');
    Route::get('/transaction/cetak', [TransactionController::class, 'cetak']);
});

// Route::post('/callback', [TransactionController::class, 'callback']);


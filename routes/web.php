<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\TicketController;
use App\Exports\CinemaExport;
use App\Exports\MovieExport;
use App\Exports\UserExport;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'home'])->name('home');
Route::get('movies/all', [MovieController::class, 'homeAllMovie'])->name('home.movies.all');

Route::get('/schedules/{movie_id}',[MovieController::class, 'movieSchedules'])->name('schedules.detail');

//daftar bioskop
Route::get('/cinemas/list', [CinemaController::class, 'listCinema'])->name('cinemas.list');
Route::get('/cinemas/{cinema_id}/schedules', [CinemaController::class, 'cinemaSchedules'])->name('cinemas.schedules');

Route::middleware('isUser')->group(function() {

    //halaman pilih kursi
Route::get('/schedules/{scheduleId}/hours/{hoursId}/show-seats', [TicketController::class, 'showSeats'])->name('schedules.show-seats');
Route::prefix('/tickets')->name('tickets.')->group(function() {
    Route::get('/', [TicketController::class, 'index'])->name('index');
    Route::post('/', [TicketController::class, 'store'])->name('store');
    Route::get('/{ticketId}/order', [TicketController::class, 'ticketOrder'])->name('order');
    Route::post('/{ticketId}/barcode', [TicketController::class, 'createBarcode'])->name('barcode');
    Route::get('/{ticketId}/payment', [TicketController::class, 'paymentPage'])->name('payment');
    Route::patch('/{ticketId}/payment/proof', [TicketController::class, 'proofPayment'])->name('payment.proof');
    Route::get('/{ticketId}', [TicketController::class, 'show'])->name('show');
    Route::get('/{ticketId}/export/pdf', [TicketController::class, 'exportPdf'])->name('export.pdf');

});
});

// tidak memerlukan data : route - view
// memerlukan data : route - controler - model - controller - view

route::get('/schedules2', function () {
    return view('schedule2.detail2-film');
})->name('schedules2.detail');

route::get('/signup', function() {
    return view('signup');
})->name('signup')->middleware('isGuest');

route::get('/login', function() {
    return view('login');
})->name('login')->middleware('isGuest');

// http method
// 1get:menampilkan halaman / mengambil data
// 2post : menambahkan data
// 3patch/put :

Route::post('/signup', [UserController::class, 'store' ] )->name('signup.store')->middleware('isGuest');

Route::post('/login', [UserController::class, 'login' ] )->name('login.auth')->middleware('isGuest');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// prefix awalan dari semua route yg ada di group prefix tersebut akan diawali dengan admin untuk url nya dan pemanggilan href nya akan diawali dengan admin sesuai name
// prefix digunakan ketika path akan digunakan berkali kali di beberapa route untuk mempersingkat pake prefix
// tanpa prefix

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/tickets/chart', [TicketController::class, 'chartData'])->name('tickets.chart');
    route::get('/dashboard', function(){
        return view('admin.dashboard');
    })->name('dashboard');

    //cinema
    route::prefix('/cinemas')->name('cinemas.')->group(function(){
        route::get('/', [CinemaController::class, 'index'])->name('index');
        route::get('/create', [CinemaController::class, 'create'])->name('create');
        route::post('/store', [CinemaController::class, 'store'])->name('store');
        route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        route::delete('/delete/{id}', [CinemaController::class, 'destroy'])->name('delete');
        route::get('/export', [CinemaController::class, 'exportExcel'])->name('export');
    });

    // Petugas
    Route::prefix('/users')->name('users.')->group(function(){
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'storeAdmin'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/Export', [UserController::class, 'exportExcel'])->name('export');

    });

    Route::prefix('/movies')->name('movies.')->group(function () {
        Route::get('/chart', [MovieController::class, 'dataChart'])->name('chart');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');//jiks kits ingin mrngupdate sekaligus beberapa data
        Route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('delete');
        Route::patch('/patch/{id}', [MovieController::class, 'patch'])->name('patch');//jika kita ingin mengupadate hanya 1 data saja
        Route::get('/export', [MovieController::Class, 'exportExcel'])->name('export');
        Route::get('/datatables', [MovieController::class, 'dataForDatatables'])->name('datatables');
    });



});

   Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function () {
    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create',[PromoController::class, 'create'])->name('create');
        Route::post('/store',[PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::patch('/deactivate/{id}', [PromoController::class, 'deactivate'])->name('deactivate');
        Route::get('/export', [PromoController::class, 'exportExcel'])->name('export');
    });

    //jadwal tayang
    Route::prefix('/schedules')->name('schedules.')->group(function(){
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('/{id}/restore', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [ScheduleController::class, 'forceDelete'])->name('forceDelete');
    });
    });







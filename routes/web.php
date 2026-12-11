<?php

use App\Models\User; 
use App\Models\Lapangan;
use App\Models\Booking;
use App\Models\jenislapangan;
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    $users = User::all(); 
    $lapangans = Lapangan::all();
    $bookings = Booking::all();
    $jenislapangans = Jenislapangan::all();
    return view('welcome', compact('users', 'lapangans', 'bookings', 'jenislapangans'));
});
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

Route::get('/booking', function() {
    return redirect('/'); 
})->name('booking.index');

Route::resource('users', UserController::class);
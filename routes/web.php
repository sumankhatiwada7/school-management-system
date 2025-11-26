<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\teachercontroller;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
    

});
Route::controller(teachercontroller::class)->group(function () {
    Route::get('/teachers', 'index')->name('teachers.teachers');
    Route::post('/teachers', 'create')->name('teachers.create');
    Route::put('/teachers/{id}', 'update')->name('teachers.update');
    Route::delete('/teachers/{id}', 'delete')->name('teachers.delete');
});



require __DIR__.'/settings.php';

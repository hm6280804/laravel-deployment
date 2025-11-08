<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index', ['name' => 'Muhammad Hanif']);
});

Route::get('/teas', function () {
    $teas = [
        ['name' => 'kashmiri chai', 'price' => 100, 'id' => 1],
        ['name' => 'chocklate chai', 'price' => 150, 'id' => 2],
        ['name' => 'Doodh malai chai', 'price' => 200, 'id' => 3],
    ];
    return view('teas.teas', ['teas' => $teas]);
});

Route::get('/teas/{id}', function ($id) {
    $teas = [
        ['name' => 'kashmiri chai', 'price' => 100, 'id' => 1],
        ['name' => 'chocklate chai', 'price' => 150, 'id' => 2],
        ['name' => 'Doodh malai chai', 'price' => 200, 'id' => 3],
    ];
    return view('teas.teaDetails', ['teas' => $teas[$id - 1]]);
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/bio-data', [HomeController::class, 'about'])->name('bioData');
Route::post('/store-user', [HomeController::class, 'store'])->name('storeUser');
Route::get('/edit-info/{id}', [HomeController::class,'editInfo'])->name('editInfo');
Route::post('/edit-info-submit/{id}', [HomeController::class,'editInfoSubmit'])->name('editInfoSubmit');
Route::delete('/delete-User-Info/{id}', [HomeController::class,'deleteInfo'])->name('deleteUserInfo');


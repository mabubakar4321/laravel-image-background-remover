<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BgRemoverController;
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
Route::get('/', [BgRemoverController::class, 'index']);
Route::post('/remove-bg', [BgRemoverController::class, 'removeBackground'])->name('remove.bg');
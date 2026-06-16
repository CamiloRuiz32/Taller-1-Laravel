<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaludosController;
use App\Http\Controllers\OperacionesController;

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
    return view('welcome');
});

Route::get('/frm_sumar',[OperacionesController::class,'frm_sumar']);
Route::post('/sumar',[OperacionesController::class,'sumar'])->name('sumar.store');

Route::get('/restar', [OperacionesController::class, 'frm_restar']);
Route::post('/restar', [OperacionesController::class, 'restar'])->name('restar.store');

Route::get('/cuadratica', [OperacionesController::class, 'frm_cuadratica']);
Route::post('/cuadratica', [OperacionesController::class, 'cuadratica']);

Route::get('/triangulo', [OperacionesController::class, 'frm_triangulo']);
Route::post('/triangulo', [OperacionesController::class, 'triangulo'])->name('triangulo.store');

Route::get('/circulo', [OperacionesController::class, 'frm_circulo']);
Route::post('/circulo', [OperacionesController::class, 'circulo'])->name('circulo.store');

Route::get('/factorial', [OperacionesController::class, 'frm_factorial']);
Route::post('/factorial', [OperacionesController::class, 'factorial'])->name('factorial.store');

Route::get('/primo', [OperacionesController::class, 'frm_primo']);
Route::post('/primo', [OperacionesController::class, 'primo'])->name('primo.store');

Route::get('/amigos', [OperacionesController::class, 'frm_amigos']);
Route::post('/amigos', [OperacionesController::class, 'amigos'])->name('amigos.store');
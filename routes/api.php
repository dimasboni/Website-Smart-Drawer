<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/cek-koin/{name}', [ApiController::class, 'cekKoin']);
Route::post('/log-pinjam', [ApiController::class, 'logPinjam']);
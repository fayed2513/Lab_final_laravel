<?php
use App\Http\Controllers\bookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [bookController::class, 'welcome']);
Route::get('/books', [bookController::class, 'index']);

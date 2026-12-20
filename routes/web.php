<?php

use App\Http\Controllers\BookPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('pages.index'));
Route::resource('pages', BookPageController::class);
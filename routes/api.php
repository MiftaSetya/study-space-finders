<?php

use App\Http\Controllers\SpaceController;
use Illuminate\Support\Facades\Route;

Route::get('/spaces', [SpaceController::class, 'index']);
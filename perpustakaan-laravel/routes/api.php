<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PenerbitController;

Route::apiResource('penerbit', PenerbitController::class);

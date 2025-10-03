<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenerbitController;

Route::get('/ping', function () {
    return response()->json(['status' => 'API OK']);
});

Route::apiResource('penerbit', PenerbitController::class);

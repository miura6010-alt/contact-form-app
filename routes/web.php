<?php

use Illuminate\Support\Facades\Route;

//  仮ルート
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return '管理画面';
    })->name('admin');
});

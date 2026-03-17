<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    view('admin::index');
});
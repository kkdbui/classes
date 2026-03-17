<?php

use Illuminate\Support\Facades\Route;

Route::get('/read', function () {
    view('read::index');
});
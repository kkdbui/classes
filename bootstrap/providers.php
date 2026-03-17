<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    \Read\Providers\ReadServiceProvider::class,
    \Admin\Providers\AdminServiceProvider::class,
];

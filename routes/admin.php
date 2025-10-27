<?php

use Appetiser\Admin\Facades\Admin;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1/admin'], function () {
    Admin::routes();
});

<?php

use Appetiser\AppSettings\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

Route::get('pages/{pageType}', PagesController::class)->middleware('page');

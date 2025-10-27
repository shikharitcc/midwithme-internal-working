<?php

use Appetiser\SearchLocation\Http\Controllers\V1\PlaceController;
use Illuminate\Support\Facades\Route;

Route::get('/places/nearby', [PlaceController::class, 'nearbySearch']);
Route::get('/places/{placesId}', [PlaceController::class, 'placeDetails']);
Route::get('/places', PlaceController::class);

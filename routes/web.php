<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\BandController;
use App\Http\Controllers\BandMembershipController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\TrackController;

Route::resource('bands', BandController::class);
Route::resource('bands.albums', AlbumController::class)->shallow();
Route::resource('albums.tracks', TrackController::class)->shallow();
Route::resource('artists', ArtistController::class);
Route::resource('instruments', InstrumentController::class);
Route::resource('band-memberships', BandMembershipController::class);

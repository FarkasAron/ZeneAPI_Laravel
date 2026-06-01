<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\BandController;
use App\Http\Controllers\BandMembershipController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\TrackController;

Route::apiResource('bands', BandController::class);
Route::get('bands/{band}/albums', [BandController::class, 'albums']);
Route::get('bands/{band}/memberships', [BandController::class, 'memberships']);

Route::apiResource('artists', ArtistController::class);
Route::get('artists/{artist}/instruments', [ArtistController::class, 'instruments']);

Route::apiResource('albums', AlbumController::class);
Route::get('albums/{album}/tracks', [AlbumController::class, 'tracks']);

Route::apiResource('tracks', TrackController::class);
Route::apiResource('instruments', InstrumentController::class);
Route::apiResource('band-memberships', BandMembershipController::class);

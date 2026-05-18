<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserContorller;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::controller(UserContorller::class)
    ->prefix('users')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{user_id}', 'show');

        Route::patch('/{user_id}', 'update_user')->middleware('auth:sanctum');
    });

Route::controller(MovieController::class)
    ->prefix('movies')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{movie_id}', 'show');

        Route::post('/', 'store')->middleware(['auth:sanctum', 'role:admin']);

        Route::patch('/{movie_id}', 'update')->middleware(['auth:sanctum', 'role:admin']);
        Route::delete('/{movie_id}', 'destroy')->middleware(['auth:sanctum', 'role:admin']);

        Route::get('/{movie_id}/tags', 'get_movie_tags');
        Route::post('/{movie_id}/add_tags', 'add_tags_to_movie')->middleware(['auth:sanctum', 'role:admin']);
        Route::delete('/{movie_id}/delete_tags', 'delete_movie_tags')->middleware(['auth:sanctum', 'role:admin']);
    });

Route::controller(SeriesController::class)
    ->prefix('series')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{series_id}', 'show');
        Route::post('/', 'store')->middleware(['auth:sanctum', 'role:admin']);
        Route::patch('/{series_id}', 'update')->middleware(['auth:sanctum', 'role:admin']);
        Route::delete('/{series_id}', 'destroy')->middleware(['auth:sanctum', 'role:admin']);

        Route::get('/{series_id}/tags', 'get_series_tags');
        Route::post('{series_id}/add_tags', 'add_tags_to_series')->middleware(['auth:sanctum', 'role:admin']);
        Route::delete('/{series_id}/delete_tags', 'delete_series_tags')->middleware(['auth:sanctum', 'role:admin']);
    });

Route::controller(TagController::class)
    ->prefix('tags')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{tag_id}', 'show');
        Route::post('/', 'store')->middleware(['auth:sanctum', 'role:admin']);
        Route::patch('/{tag_id}', 'update')->middleware(['auth:sanctum', 'role:admin']);
        Route::delete('/{tag_id}', 'destroy')->middleware(['auth:sanctum', 'role:admin']);
    });

Route::controller(RateController::class)->group(function () {
    // Movies Rates
    Route::get('movies/{movie_id}/rates', 'get_rates_from_movie');
    Route::post('movies/{movie_id}/add_rates', 'add_rates_to_movie')->middleware('auth:sanctum');
    Route::patch('movies/{rate_id}/{movie_id}/update_rates', 'update_rates_movies')->middleware('auth:sanctum');
    Route::delete('movies/{rate_id}/{movie_id}/delete_rates', 'delete_rate_from_movie')->middleware('auth:sanctum');

    // Series Rates
    Route::get('series/{series_id}/rates', 'get_rates_from_series');
    Route::post('series/{series_id}/add_rates', 'add_rates_to_series')->middleware('auth:sanctum');
    Route::patch('series/{rate_id}/{series_id}/update_rates', 'update_rates_series')->middleware('auth:sanctum');
    Route::delete('series/{rate_id}/{series_id}/delete_rates', 'delete_rate_from_series')->middleware('auth:sanctum');

    // Episodes Rates
    Route::get('episodes/{episode_id}/rates', 'get_rates_from_episode');
    Route::post('episodes/{episode_id}/add_rates', 'add_rates_to_episode')->middleware('auth:sanctum');
    Route::patch('episodes/{rate_id}/{episode_id}/update_rates', 'update_rates_episodes')->middleware('auth:sanctum');
    Route::delete('episodes/{rate_id}/{episode_id}/delete_rates', 'delete_rate_from_episode')->middleware('auth:sanctum');
});

Route::controller(EpisodeController::class)
    ->prefix('episodes')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{episode_id}', 'show');
        Route::post('/{series_id}', 'store')->middleware(['auth:sanctum', 'role:admin']);
        Route::patch('/{series_id}/{episode_id}', 'update')->middleware(['auth:sanctum', 'role:admin']);
        Route::delete('/{episode_id}', 'destroy')->middleware(['auth:sanctum', 'role:admin']);
    });

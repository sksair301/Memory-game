<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;

Route::get('/', function () {
    return redirect()->route('players.index');
});

/*
|--------------------------------------------------------------------------
| Player CRUD
|--------------------------------------------------------------------------
*/

Route::resource('players', PlayerController::class);

/*
|--------------------------------------------------------------------------
| Memory Game
|--------------------------------------------------------------------------
*/

Route::prefix('game')->controller(GameController::class)->group(function () {

    Route::get('/', 'index')->name('game.index');

    Route::post('/start', 'start')->name('game.start');

    Route::post('/flip', 'flip')->name('game.flip');

    Route::post('/reset', 'reset')->name('game.reset');

});

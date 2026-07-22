<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use App\Services\MemoryGamesService;


class GameController extends Controller
{
    protected MemoryGameService $gameService;

    public function __construct(MemoryGameService $gameService){
        $this->gameService = $gameService;
    }

    public function index(){

        $players = Player::all();
        return view('game.index', compact('players'));
    }

    public Function start(Request $request){
        $request->validate([

            'player_id' => 'required|exists:players,id',

        ]);

        session([
            'player_id' => $request->input('player_id'),
            'board' => $this->gameService->generateBoard(),
            'flipped_cards' => [],
            'matched_pairs' => 0,
            'start_time' => now()->timestamp,
        ]);

        return redirect()->route('game.index');
    }
}

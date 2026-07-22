@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Memory Match Game
</h2>

<div class="card">

    <div class="card-body">

        <form action="{{ route('game.start') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Select Player
                </label>

                <select
                    name="player_id"
                    class="form-select"
                    required>

                    <option value="">
                        Select Player
                    </option>

                    @foreach($players as $player)

                        <option value="{{ $player->id }}">

                            {{ $player->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button class="btn btn-success">

                Start Game

            </button>

        </form>

    </div>

</div>

@endsection
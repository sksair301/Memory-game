@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Players</h2>

    <a href="{{ route('players.create') }}" class="btn btn-primary">
        + Add Player
    </a>

</div>

@if($players->count())

<table class="table table-bordered table-hover bg-white">

    <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th width="220">Actions</th>
        </tr>

    </thead>

    <tbody>

    @foreach($players as $player)

        <tr>

            <td>{{ $player->id }}</td>

            <td>{{ $player->name }}</td>

            <td>{{ $player->email }}</td>

            <td>

                <a href="{{ route('players.edit', $player) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('players.destroy', $player) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this player?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@else

<div class="alert alert-info">

    No players found.

</div>

@endif

@endsection
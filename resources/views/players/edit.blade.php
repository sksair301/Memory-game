@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Player</h2>

<form action="{{ route('players.update', $player) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $player->name) }}"
            class="form-control @error('name') is-invalid @enderror">

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <div class="mb-3">

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $player->email) }}"
            class="form-control @error('email') is-invalid @enderror">

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <button class="btn btn-primary">
        Update Player
    </button>

    <a href="{{ route('players.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection
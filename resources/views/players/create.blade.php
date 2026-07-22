@extends('layouts.app')

@section('content')

<h2 class="mb-4">Add Player</h2>

<form action="{{ route('players.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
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
            value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror">

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <button class="btn btn-success">
        Save Player
    </button>

    <a href="{{ route('players.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection
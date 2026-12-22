@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <h2>Masuk</h2>
    <p>Gunakan nama akun atau alamat email dan kata sandi.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="username">Nama akun</label>
        <input id="username" name="username" value="{{ old('username') }}" required autofocus>

        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>
@endsection

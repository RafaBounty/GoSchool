@extends('layouts.auth')

@section('content')
<h2>Register</h2>

<form method="POST" action="/register">
    @csrf

    <input type="text" name="name" placeholder="Nama"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <button type="submit">Daftar</button>
</form>

<a href="/login">Sudah punya akun? Login</a>
@endsection
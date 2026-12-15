@extends('layout')
@section('content')
<h2>Login</h2><form method="post" action="/login">@csrf
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" required>
<button>Masuk</button></form>
@endsection

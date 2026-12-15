@extends('layout')
@section('content')
<h2>Dashboard</h2><p>Halo, {{ auth()->user()->name }}</p>
@can('registration')<a href="/patients">Master pasien</a>@endcan
<form method="post" action="/logout">@csrf
<button>Keluar</button></form>
@endsection

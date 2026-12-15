@extends('layout')
@section('content')
<h2>Edit pasien</h2>
<form method="post" action="/patients/{{ $patient->id }}">
@csrf @method('PUT')
<input name="no_rm" value="{{ old('no_rm',$patient->no_rm) }}">
<input name="name" value="{{ old('name',$patient->name) }}">
<input type="date" name="birth_date"
 value="{{ old('birth_date',$patient->birth_date) }}">
<select name="sex">
<option @selected($patient->sex==='L')>L</option>
<option @selected($patient->sex==='P')>P</option></select>
<button>Perbarui</button></form>
<a href="/patients">Kembali</a>
@endsection

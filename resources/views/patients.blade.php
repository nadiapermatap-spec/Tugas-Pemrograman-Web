@extends('layout')
@section('content')
<h2>Master pasien</h2>
<form method="get"><input name="q" value="{{ $q }}">
<button>Cari</button></form>
<form method="post" action="/patients">@csrf
<input name="no_rm" placeholder="Nomor RM" required>
<input name="name" placeholder="Nama" required>
<input type="date" name="birth_date" required>
<select name="sex"><option>L</option><option>P</option></select>
<button>Simpan</button></form>
<table><tr><th>RM</th><th>Nama</th><th>Aksi</th></tr>
@foreach($patients as $patient)
<tr><td>{{ $patient->no_rm }}</td><td>{{ $patient->name }}</td>
<td><a href="/patients/{{ $patient->id }}/edit">Edit</a>
<form method="post" action="/patients/{{ $patient->id }}">
@csrf @method('DELETE')<button>Hapus</button></form></td></tr>
@endforeach</table>
@endsection

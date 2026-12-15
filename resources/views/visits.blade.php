@extends('layout')
@section('content')
@can('doctor')<h2>Kunjungan Dokter</h2>@else<h2>Daftar Kunjungan</h2>@endcan
<a href="/dashboard">Dashboard</a>
@can('registration')
<form method="post" action="/visits">@csrf
<select name="patient_id">@foreach($patients as $p)
<option value="{{ $p->id }}">{{ $p->no_rm }} - {{ $p->name }}</option>
@endforeach</select>
<select name="doctor_id">@foreach($doctors as $d)
<option value="{{ $d->id }}">{{ $d->name }}</option>
@endforeach</select><input type="date" name="visit_date" required>
<button>Daftar</button></form>@endcan
@if($visits->isEmpty())
<p>Belum ada kunjungan.</p>
@else
<table><tr><th>Pasien</th><th>Tanggal</th>@can('registration')<th>Dokter</th>@endcan<th>Status</th>@can('doctor')<th>Aksi</th>@endcan</tr>
@foreach($visits as $v)<tr><td>{{ $v->patient->name }}</td>
<td>{{ $v->visit_date }}</td>@can('registration')<td>{{ $v->doctor->name }}</td>@endcan
<td>{{ $v->completed_at ? 'Selesai' : 'Menunggu' }}</td>
@can('doctor')<td><a href="/visits/{{ $v->id }}/edit">{{ $v->completed_at ? 'Lihat SOAP' : 'Isi SOAP' }}</a></td>@endcan
</tr>@endforeach</table>
@endif
@endsection

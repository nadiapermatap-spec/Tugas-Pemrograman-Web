@extends('layout')
@section('content')
<h2>SOAP: {{ $visit->patient->name }}</h2>
<form method="post" action="/visits/{{ $visit->id }}">
@csrf @method('PUT')
@foreach(['subjective'=>'Subjektif','objective'=>'Objektif',
'assessment'=>'Asesmen','plan'=>'Rencana'] as $key=>$label)
<p><label>{{ $label }}<br>
<textarea name="{{ $key }}" rows="3" cols="60" required
 @disabled($visit->completed_at)>{{ old($key,$visit->$key) }}</textarea>
</label></p>@endforeach
@if(!$visit->completed_at)<button>Selesaikan</button>@endif
</form><a href="/visits">Kembali</a>
@endsection

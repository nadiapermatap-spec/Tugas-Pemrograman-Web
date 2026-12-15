<!doctype html><html lang="id"><head>
<meta charset="utf-8"><title>Smart RME</title>
<style>body{font:16px Arial;margin:40px;color:#174b60}
input,select,textarea,button{padding:8px;margin:4px}
table{border-collapse:collapse}td,th{padding:8px;
border:1px solid #ccc} a{margin:6px}</style></head><body>
<h1>Smart RME UMH</h1>
@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
@yield('content')</body></html>

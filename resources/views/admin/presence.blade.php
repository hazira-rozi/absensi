@extends('layouts.app')

@section('content')
<div class="container text-center">
    <h4>Presence Recorded</h4>
    <pre>{{ json_encode($log, JSON_PRETTY_PRINT) }}</pre>
</div>
@endsection

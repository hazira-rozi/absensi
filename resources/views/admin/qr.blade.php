@extends('layouts.admin')

@section('title', 'Dynamic Encrypted QR')

@section('content')
<div class="text-center mt-5">
    <h4>Dynamic Encrypted QR (5-min expiry)</h4>
    <div class="my-4">{!! $qrSvg !!}</div>

    <div class="mt-4">
        <h6>Encrypted Payload (scanned by app)</h6>
        <pre class="bg-light p-3 border rounded">{{ $encrypted }}</pre>
    </div>

    <p class="text-muted mt-3 small">Auto refresh every 5 minutes</p>
</div>

<script>
    // Refresh every 5 minutes
    setTimeout(() => location.reload(), 5 * 60 * 1000);
</script>
@endsection

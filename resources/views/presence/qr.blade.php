@extends('layouts.admin')

@section('title', 'Dynamic Encrypted QR (5-Minute Token)')

@section('content')
<div class="text-center mt-5">
  <h4>Encrypted QR (valid 5 minutes)</h4>
  <div class="my-4">{!! $qrSvg !!}</div>

  <div class="mt-3">
    <h6>Encrypted Payload (for Android decryption only)</h6>
    <pre class="bg-light p-3 border rounded" style="word-wrap: break-word;">{{ $encryptedPayload }}</pre>
  </div>

  <p class="text-muted mt-3 small">QR refreshes automatically every 5 minutes.</p>
</div>

<script>
  // Auto refresh every 5 minutes
  setTimeout(() => location.reload(), 5 * 60 * 1000);
</script>
@endsection

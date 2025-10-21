@extends('Frontend.master')

@section('content')
  <div class="container" style="padding-top:120px; padding-bottom:120px">
    <div class="text-center">
      <h2 class="text-success">Payment Successful</h2>
      <p class="lead">Thank you — your payment was received. Transaction details:</p>
      <pre>{{ print_r($data, true) }}</pre>
      <a href="/" class="btn btn-warning">Back to Home</a>
    </div>
  </div>
@endsection

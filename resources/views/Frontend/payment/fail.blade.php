@extends('Frontend.master')

@section('content')
  <div class="container" style="padding-top:120px; padding-bottom:120px">
    <div class="text-center">
      <h2 class="text-danger">Payment Failed</h2>
      <p class="lead">Unfortunately your payment did not complete. Details:</p>
      <pre>{{ print_r($data, true) }}</pre>
      <a href="/checkout" class="btn btn-warning">Return to Checkout</a>
    </div>
  </div>
@endsection

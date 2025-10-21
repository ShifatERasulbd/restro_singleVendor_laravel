@extends('Frontend.master')

@section('content')
  <div class="container" style="padding-top:120px; padding-bottom:120px">
    <div class="text-center">
      <h2 class="text-warning">Payment Cancelled</h2>
      <p class="lead">You cancelled the payment. If this was a mistake, you can try again.</p>
      <a href="/checkout" class="btn btn-warning">Return to Checkout</a>
    </div>
  </div>
@endsection

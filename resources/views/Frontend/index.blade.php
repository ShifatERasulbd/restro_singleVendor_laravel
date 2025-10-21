@extends('Frontend.master')
@section('content')
@include('Frontend.widgets.slider');
@include ('Frontend.widgets.categorySlider')
@include ('Frontend.widgets.FeaturedItems')
@include ('Frontend.widgets.OfferBanner')
@include ('Frontend.widgets.OnTable')
@include ('Frontend.widgets.PopularItems')

 </div>
<!-- Drawer -->
<div class="drawer" id="drawer">
  <button class="close-btn" id="closeDrawer">&times;</button>
  <h2 style="
    padding-top: 50px;
">Shopping Cart</h2>
  <p>Your items will appear here...</p>
</div>
<!-- Overlay -->
<div class="overlay" id="overlay"></div>
@endsection
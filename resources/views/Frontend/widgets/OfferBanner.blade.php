<!-- Offers -->
@if($offerBanners->count() > 0)
<section class="offer-section">
  <div class="container-width">
    <div class="row">
      @foreach($offerBanners as $index => $banner)
        <div class="col-md-6 mb-3 scroll-animate {{ $index % 2 == 0 ? 'slide-left' : 'slide-right' }}">
          <div>
            @if($banner->link)
              <a href="{{ $banner->link }}" target="_blank">
                <img src="{{ asset($banner->image) }}" class="img-fluid" alt="Offer Banner" style="border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
              </a>
            @else
              <img src="{{ asset($banner->image) }}" class="img-fluid" alt="Offer Banner" style="border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif
<!-- offers -->

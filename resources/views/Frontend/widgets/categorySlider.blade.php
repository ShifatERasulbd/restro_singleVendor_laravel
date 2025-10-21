<section class="product-slider-section product-slider-padding" aria-label="Food categories">

  <div class="product-container product-container-no-margin">
    <div class="owl-carousel owl-theme" id="product-slider" role="list" aria-label="Food categories carousel">

      @foreach($menuCategories as $category)
      <a href="{{ url('/category/' . $category->slug) }}" role="listitem" aria-label="View {{ $category->name }} category">
        <div class="item">
          <div class="card product-card">
            <img src="{{ $category->image ? asset( $category->image) : asset('Frontend/assets/images/placeholder.png') }}" class="category-icon" alt="{{ $category->name }} category icon" loading="lazy">
            <div class="card-body">
              <h5>{{ $category->name }}</h5>
            </div>
          </div>
        </div>
      </a>
      @endforeach

    </div>
  </div>
</section>
<!-- category Slider  -->
<section class="simple-slider" aria-label="Featured promotions">
  <div class="slider-container">
    <div class="slider-wrapper">
      @foreach($sliders as $index => $slider)
      <div class="slide {{ $index == 0 ? 'active' : '' }}" style="background-image: url('{{ asset( $slider->image) }}')">
        <div class="slide-content">
          <h2>{{ $slider->title }}</h2>
          <p>{{ $slider->description }}</p>
          <a href="{{ $slider->button_link }}" class="slide-btn">{{ $slider->button_text }}</a>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Navigation Arrows -->
    <button class="slider-nav prev" id="prevSlideBtn">&#8249;</button>
    <button class="slider-nav next" id="nextSlideBtn">&#8250;</button>

    <!-- Dots Navigation -->
    <div class="slider-dots">
      @for($i = 1; $i <= count($sliders); $i++)
      <span class="dot {{ $i == 1 ? 'active' : '' }}" data-slide="{{ $i }}"></span>
      @endfor
    </div>
  </div>
</section>
<!-- End Slider -->
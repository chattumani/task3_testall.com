<section id="mudrovaxis" class="hero-nl">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
     

      <!-- Text Right -->
     <div class="col-md-6 mudrovaxis-nl-content">

  <h3 class="mudrovaxis-nl-heading">
    {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="mudrovaxis-nl-text">
    {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="mudrovaxis-nl-text">
    {!! __('mudrovaxis.intro2') !!}
  </p>

  <h5 class="mudrovaxis-nl-subtitle">
    {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
  </h5>

  <div class="mudrovaxis-nl-attributes">
    <div class="mudrovaxis-nl-item">
      <i class="bi bi-check-lg"></i>
      {{ __('mudrovaxis.attr1') }}
    </div>

    <div class="mudrovaxis-nl-item">
      <i class="bi bi-check-lg"></i>
      {{ __('mudrovaxis.attr2') }}
    </div>

    <div class="mudrovaxis-nl-item">
      <i class="bi bi-check-lg"></i>
      {{ __('mudrovaxis.attr3') }}
    </div>
  </div>

</div>

	   <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mocknl.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>
    </div>
  </div>
</section>
<hr/>
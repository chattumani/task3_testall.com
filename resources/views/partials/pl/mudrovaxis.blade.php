<section id="mudrovaxis" class="mudrovaxis-pl ">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Image -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockpl.png') }}"
             class="mudrovaxis-img-pl img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Content -->
      <div class="col-md-6">
        <h2 class="mudrovaxis-title-pl">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-text-pl">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="mudrovaxis-text-pl">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrovaxis-subtitle-pl">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <ul class="mudrovaxis-list-pl">
          <li><i class="bi bi-check-circle-fill"></i> {{ __('mudrovaxis.attr1') }}</li>
          <li><i class="bi bi-check-circle-fill"></i> {{ __('mudrovaxis.attr2') }}</li>
          <li><i class="bi bi-check-circle-fill"></i> {{ __('mudrovaxis.attr3') }}</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<hr />
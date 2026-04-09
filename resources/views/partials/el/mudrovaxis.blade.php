<section id="mudrovaxis" class="theme-el mudrovaxis-el">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- CONTENT -->
      <div class="col-md-6 mudrovaxis-el-content">

        <h2 class="mudrovaxis-el-title">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-el-text">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="mudrovaxis-el-text">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrovaxis-el-subtitle">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- POINTS -->
        <div class="mudrovaxis-el-points">

          <div class="mudrovaxis-el-point">
            <i class="bi bi-check-lg"></i>
            <span>{{ __('mudrovaxis.attr1') }}</span>
          </div>

          <div class="mudrovaxis-el-point">
            <i class="bi bi-check-lg"></i>
            <span>{{ __('mudrovaxis.attr2') }}</span>
          </div>

          <div class="mudrovaxis-el-point">
            <i class="bi bi-check-lg"></i>
            <span>{{ __('mudrovaxis.attr3') }}</span>
          </div>

        </div>
      </div>

      <!-- IMAGE -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockel.png') }}" 
             class="mudrovaxis-el-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

    </div>
  </div>
</section>

<hr/>

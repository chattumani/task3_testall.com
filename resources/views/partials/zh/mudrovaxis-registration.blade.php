<section class="theme-zh registration-zh">
  <div class="container position-relative">

    <h2 class="registration-title-zh text-center mb-5">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4 justify-content-center">

      <!-- Step 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-zh">
          <div class="reg-icon-zh">01</div>
          <i class="bi bi-person-plus"></i>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-zh">
          <div class="reg-icon-zh">02</div>
          <i class="bi bi-envelope-check"></i>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-zh">
          <div class="reg-icon-zh">03</div>
          <i class="bi bi-cash-stack"></i>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-zh">
          <div class="reg-icon-zh">04</div>
          <i class="bi bi-graph-up-arrow"></i>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section class="theme-zh app-promo-zh">
  <div class="container position-relative">
    <div class="row g-5 align-items-center">

      <!-- Text Content -->
      <div class="col-md-6 text-md-start text-center">
        <h3 class="app-title-zh">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="app-text-zh">
           {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>

        <a href="#register" class="btn app-btn-zh mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="app-img-wrap-zh">
          <img src="{{ asset('images/bitcoinzh.png') }}" 
               class="app-img-zh img-fluid"
               alt="Mudrovaxis Trading App">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>



<section class="theme-zh benefits-zh">
  <div class="container position-relative">

    <h2 class="benefits-title-zh text-center mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="benefit-card-zh">
          <i class="bi bi-hand-thumbs-up"></i>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="benefit-card-zh">
          <i class="bi bi-coin"></i>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="benefit-card-zh">
          <i class="bi bi-cpu"></i>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4">
        <div class="benefit-card-zh">
          <i class="bi bi-bar-chart-line"></i>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4">
        <div class="benefit-card-zh">
          <i class="bi bi-shield-check"></i>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4">
        <div class="benefit-card-zh">
          <i class="bi bi-exclamation-triangle"></i>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
<section class="theme-zh legitimacy-zh">
  <div class="container">
    <div class="row g-5 align-items-start">

      <!-- LEFT IMAGE -->
      <div class="col-lg-5 col-md-6 text-center">
        <div class="legit-img-wrap-zh">
          <img src="{{ asset('images/mudrovaxis-legitzh.png') }}"
               class="legit-img-zh img-fluid"
               alt="{{ config('app.brand_name') }} Legitimacy">
        </div>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-lg-7 col-md-6">
        <h3 class="legit-title-zh mb-3">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="legit-text-zh">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="legit-text-zh opacity-90">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legit-subtitle-zh mt-4">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <ul class="legit-list-zh mt-3">
          <li><i class="bi bi-check-circle-fill"></i> {{ __('legitimacy.factor1') }}</li>
          <li><i class="bi bi-check-circle-fill"></i> {{ __('legitimacy.factor2') }}</li>
          <li><i class="bi bi-check-circle-fill"></i> {{ __('legitimacy.factor3') }}</li>
          <li><i class="bi bi-check-circle-fill"></i> {{ __('legitimacy.factor4') }}</li>
        </ul>

        <a href="#register" class="btn legit-btn-zh mt-4">
          {{ __('legitimacy.cta') }}
        </a>
      </div>

    </div>
  </div>
</section>


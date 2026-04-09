<section  class="mudrovaxis-section  py-5">
  <div class="container">

    <!-- Section Header -->
    <div class="text-center mb-5">
      <span class="section-badge">
        {{ config('app.brand_name') }}
      </span>
      <h2 class="section-title">
        {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
      </h2>
    </div>

    <!-- Steps -->
    <div class="row g-4 justify-content-center">

      <!-- Step 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-step">
          <span class="step-no">01</span>
          <i class="bi bi-person-plus"></i>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 2 (Highlight) -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-step">
          <span class="step-no">02</span>
          <i class="bi bi-envelope-check"></i>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-step">
          <span class="step-no">03</span>
          <i class="bi bi-wallet2"></i>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-step">
          <span class="step-no">04</span>
          <i class="bi bi-graph-up-arrow"></i>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>

<section  class="mudrovaxis-section py-5">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <span class="section-badge mb-3 d-inline-block">
          {{ config('app.brand_name') }} App
        </span>

        <h3 class="section-title mb-3">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="section-desc">
          {{ __('mudrovaxis_app.text') }}
        </p>

        <a href="#register" class="btn btn-theme btn-lg mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-lg-6 text-center">
  <div class="app-image-card-ar">
    <img src="{{ asset('images/bitcoinar.jpg') }}"
         alt="Mudrovaxis Trading App"
         class="img-fluid app-image-ar">
  </div>
</div>


    </div>
  </div>
</section>
<hr/>
<section class="mudrovaxis-section py-5">
  <div class="container">
    <!-- Heading -->
    <div class="text-center mb-5">
      <span class="section-badge-ar">
        {{ config('app.brand_name') }}
      </span>

      <h2 class="section-title-ar">
        {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
      </h2>
    </div>

    <!-- Cards -->
    <div class="row g-4">

      @php
        $cards = [
          ['icon'=>'bi-hand-thumbs-up','title'=>'benefits.benefit1_title','text'=>'benefits.benefit1_text'],
          ['icon'=>'bi-coin','title'=>'benefits.benefit2_title','text'=>'benefits.benefit2_text'],
          ['icon'=>'bi-cpu','title'=>'benefits.benefit3_title','text'=>'benefits.benefit3_text'],
          ['icon'=>'bi-bar-chart-line','title'=>'security.benefit1_title','text'=>'security.benefit1_text'],
          ['icon'=>'bi-shield-check','title'=>'security.benefit2_title','text'=>'security.benefit2_text'],
          ['icon'=>'bi-exclamation-triangle','title'=>'security.benefit3_title','text'=>'security.benefit3_text'],
        ];
      @endphp

      @foreach($cards as $card)
      <div class="col-md-4">
        <div class="feature-card-ar h-100 text-center">
          <div class="icon-wrap-ar">
            <i class="bi {{ $card['icon'] }}"></i>
          </div>

          <h5 class="feature-title-ar fw-bold mt-3">
            {{ __($card['title']) }}
          </h5>

          <p class="feature-text-ar">
            {!! __($card['text'], ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>
      @endforeach

    </div>
  </div>
</section>

<hr/>
<section id="mudrovaxis-legitimacy" class="legitimacy-section py-5">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- IMAGE -->
      <div class="col-lg-6">
        <div class="app-image-card-ar">
          <img src="{{ asset('images/mudrovaxis-legitar.jpg') }}"
               alt="{{ config('app.brand_name') }} Legitimacy"
               class="img-fluid app-image-ar">
        </div>
      </div>

      <!-- CONTENT -->
      <div class="col-lg-6 legitimacy-content">

        <span class="section-badge">
          {{ config('app.brand_name') }} • Trust & Security
        </span>

        <h3 class="section-title mt-2">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="section-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="section-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legitimacy-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- TRUST POINTS -->
        <ul class="trust-list">
          <li><i class="bi bi-shield-check"></i> {{ __('legitimacy.factor1') }}</li>
          <li><i class="bi bi-lock-fill"></i> {{ __('legitimacy.factor2') }}</li>
          <li><i class="bi bi-patch-check-fill"></i> {{ __('legitimacy.factor3') }}</li>
          <li><i class="bi bi-people-fill"></i> {{ __('legitimacy.factor4') }}</li>
        </ul>

        <a href="#register" class="btn btn-theme btn-lg mt-3">
          {{ __('legitimacy.cta') }}
        </a>

      </div>
    </div>
  </div>
</section>

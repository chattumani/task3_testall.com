<section id="registration" class="tr-register-section">
  <div class="container">

    <!-- Heading -->
    <h2 class="tr-register-title text-center">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- Steps -->
    <div class="row g-4 mt-4">

      <div class="col-md-3 col-sm-6">
        <div class="tr-register-card">
          <div class="tr-register-icon">
            <i class="bi bi-person-plus"></i>
          </div>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="tr-register-card">
          <div class="tr-register-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="tr-register-card">
          <div class="tr-register-icon">
            <i class="bi bi-cash-coin"></i>
          </div>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="tr-register-card">
          <div class="tr-register-icon">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>



<section  class="tr-app-section">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-md-6 text-md-start text-center">
        <h3 class="tr-app-title">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="tr-app-text">
           {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>

        <a href="#register" class="tr-app-btn">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-md-6 text-center">
        <div class="tr-app-img-wrap">
          <img src="{{ asset('images/bitcointr.png') }}"
               class="tr-app-img"
               alt="Mudrovaxis Trading Platform">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>



<section  class="tr-benefits-section">
  <div class="container">

    <h2 class="tr-benefits-title text-center">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4 mt-4">

      <!-- 1 -->
      <div class="col-md-4">
        <div class="tr-benefit-card">
          <div class="tr-benefit-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- 2 -->
      <div class="col-md-4">
        <div class="tr-benefit-card">
          <div class="tr-benefit-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- 3 -->
      <div class="col-md-4">
        <div class="tr-benefit-card">
          <div class="tr-benefit-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- 4 -->
      <div class="col-md-4">
        <div class="tr-benefit-card">
          <div class="tr-benefit-icon">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- 5 -->
      <div class="col-md-4">
        <div class="tr-benefit-card">
          <div class="tr-benefit-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- 6 -->
      <div class="col-md-4">
        <div class="tr-benefit-card">
          <div class="tr-benefit-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
<section id="mudrovaxis-legitimacy" class="tr-legitimacy-section">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- IMAGE -->
     

      <!-- CONTENT -->
      <div class="col-md-6">
        <h3 class="tr-legitimacy-title">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="tr-legitimacy-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="tr-legitimacy-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="tr-legitimacy-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <ul class="tr-legitimacy-list">
          <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor1') }}</li>
          <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor2') }}</li>
          <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor3') }}</li>
          <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor4') }}</li>
        </ul>

        <a href="#register" class="tr-legitimacy-btn">
          {{ __('legitimacy.cta') }}
        </a>
      </div>
	   <div class="col-md-6 text-center">
        <div class="tr-legitimacy-img-wrap">
          <img src="{{ asset('images/mudrovaxis-legittr.png') }}"
               class="tr-legitimacy-img"
               alt="{{ config('app.brand_name') }} Legitimacy">
        </div>
      </div>

    </div>
  </div>
</section>

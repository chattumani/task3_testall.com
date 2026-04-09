<section  class="mudrovaxis-pl">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 display-6">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>
	<div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-card-text fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step1_title') }}</h5>
          <p class="small text-muted">{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class=" bi bi-graph-up-arrow fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step2_title') }}</h5>
          <p class="small text-muted">{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-currency-exchange fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step3_title') }}</h5>
          <p class="small text-muted">{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-bar-chart-line-fill fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step4_title') }}</h5>
          <p class="small text-muted">{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>


<section id="mudrovaxis_apppl" class="mudrovaxis-app-pl">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 text-md-start text-center">
        <h2 class="mudrovaxis-app-title-pl mb-4">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-app-text-pl">
          {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>

        <a href="#register" class="btn mudrovaxis-app-btn-pl btn-lg mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="mudrovaxis-app-img-wrap-pl">
          <img src="{{ asset('images/bitcoinpl.png') }}"
               class="img-fluid mudrovaxis-app-img-pl"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section id="mudrovaxis-benefitspl" class="benefits-pl">
  <div class="container">

    <h2 class="text-center benefits-title-pl mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="benefit-card-pl">
          <div class="benefit-icon-pl">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="benefit-card-pl">
          <div class="benefit-icon-pl">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="benefit-card-pl">
          <div class="benefit-icon-pl">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4">
        <div class="benefit-card-pl">
          <div class="benefit-icon-pl">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4">
        <div class="benefit-card-pl">
          <div class="benefit-icon-pl">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4">
        <div class="benefit-card-pl">
          <div class="benefit-icon-pl">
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
<section id="mudrovaxis-legitimacy" class="legitimacy-pl">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Image -->
     

      <!-- Content -->
      <div class="col-md-6">
        <h2 class="legitimacy-title-pl">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="legitimacy-text-pl">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="legitimacy-text-pl">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legitimacy-subtitle-pl">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <ul class="legitimacy-list-pl">
          <li><i class="bi bi-shield-check"></i> {{ __('legitimacy.factor1') }}</li>
          <li><i class="bi bi-lock-fill"></i> {{ __('legitimacy.factor2') }}</li>
          <li><i class="bi bi-bank2"></i> {{ __('legitimacy.factor3') }}</li>
          <li><i class="bi bi-patch-check-fill"></i> {{ __('legitimacy.factor4') }}</li>
        </ul>

        <a href="#register" class="btn legitimacy-btn-pl btn-lg mt-4">
          {{ __('legitimacy.cta') }}
        </a>
      </div>
 <div class="col-md-6 text-center">
        <div class="legitimacy-img-wrap-pl">
          <img src="{{ asset('images/mudrovaxis-legitpl.png') }}"
               class="img-fluid legitimacy-img-pl"
               alt="{{ config('app.brand_name') }} Legitimacy">
        </div>
      </div>
    </div>
  </div>
</section>

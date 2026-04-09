<section class="mudrovaxis-registration-ru">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 display-6">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>
	<div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div class="registration-card text-center h-100">
    <div class=" mb-3"><i class="bi bi-person-plus fs-2 "></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step1_title') }}</h5>
          <p class="small text-muted">{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="registration-card text-center h-100">
    <div class=" mb-3"><i class="bi bi-envelope-check fs-2 "></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step2_title') }}</h5>
          <p class="small text-muted">{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="registration-card text-center h-100">
    <div class=" mb-3"><i class="bi bi-cash-stack fs-2 "></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step3_title') }}</h5>
          <p class="small text-muted">{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="registration-card text-center h-100">
    <div class=" mb-3"><i class="bi bi-graph-up-arrow fs-2 "></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step4_title') }}</h5>
          <p class="small text-muted">{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>


<section class="mudrovaxis-app-ru">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-md-6 text-md-start text-center">
        <h3 class="mudrovaxis-app-title">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="mudrovaxis-app-text">
           {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>

        <a href="#register" class="btn mudrovaxis-app-btn mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-md-6 text-center">
        <div class="mudrovaxis-app-img-wrap">
          <img src="{{ asset('images/bitcoinru.png') }}"
               class="img-fluid"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>



<section  class="mudrovaxis-benefits-ru">
  <div class="container">

    <h2 class="benefits-title text-center mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card -->
      <div class="col-md-4">
        <div class="benefit-cardru h-100">
          <div class="benefit-iconru">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-cardru h-100">
          <div class="benefit-iconru">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-cardru h-100">
          <div class="benefit-iconru">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-cardru h-100">
          <div class="benefit-iconru">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-cardru h-100">
          <div class="benefit-iconru">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-cardru h-100">
          <div class="benefit-iconru">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="mudrovaxis-legitimacy" class="mudrovaxis-section py-5 mt-5 theme-section">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitru.png') }}" 
             class="legitimacy-img-pt img-fluid" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3>{!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}</h3>
        <p>{!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}</p>

        <h5 class="mudrovaxis-subtitle">{!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}</h5>

        <div class="mudrovaxis-attributes">
          <div class="mudrovaxis-item"><i class="bi bi-check-lg "></i> {{ __('legitimacy.factor1') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg "></i> {{ __('legitimacy.factor2') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg "></i> {{ __('legitimacy.factor3') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg "></i> {{ __('legitimacy.factor4') }}</div>
        </div>

        <!-- Button -->
        <div class="mt-4">
          <a href="#register" class="btn btn-primary btn-lg" style="background: var(--themeColor); border-color: var(--themeColor);">{{ __('legitimacy.cta') }}</a>
        </div>
      </div>

    </div>
  </div>
</section>

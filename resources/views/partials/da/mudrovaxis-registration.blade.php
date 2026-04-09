<section id="mudrovaxis-registration" class="registration-section py-5">
  <div class="container">

    <h2 class="text-center fw-bold mb-5 registration-heading">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-card-new">
          <span class="step-badge">1</span>
          <div class="icon-circle">
            <i class="bi bi-person-plus"></i>
          </div>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-card-new">
          <span class="step-badge">2</span>
          <div class="icon-circle">
            <i class="bi bi-envelope-check"></i>
          </div>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-card-new">
          <span class="step-badge">3</span>
          <div class="icon-circle">
            <i class="bi bi-cash-stack"></i>
          </div>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-card-new">
          <span class="step-badge">4</span>
          <div class="icon-circle">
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



<section id="mudrovaxis_app" class="mudrovaxis-app-new py-5">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6">
        <div class="app-content-box">
          <h3 class="app-title">
            {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="app-text">
           {{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}
          </p>

          <a href="#register" class="btn btn-danger btn-lg mt-3">
            {{ __('mudrovaxis_app.button') }}
          </a>
        </div>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="">
          <img src="{{ asset('images/bitcoinda.png') }}"
               class="mudrovaxis-img img-fluid"
               alt="Mudrovaxis Trading App">
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section id="mudrovaxis-benefits" class="benefits-section benefits-da  py-5">
  <div class="container">

    <h2 class="text-center fw-bold mb-5 benefits-heading">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card -->
      <div class="col-md-4" >
        <div class="benefit-card-new">
          <div class="benefit-icon-new"><i class="bi bi-hand-thumbs-up"></i></div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card-new">
          <div class="benefit-icon-new"><i class="bi bi-coin"></i></div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card-new ">
          <div class="benefit-icon-new"><i class="bi bi-cpu"></i></div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card-new">
          <div class="benefit-icon-new"><i class="bi bi-bar-chart-line"></i></div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card-new">
          <div class="benefit-icon-new"><i class="bi bi-shield-check"></i></div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card-new">
          <div class="benefit-icon-new"><i class="bi bi-exclamation-triangle"></i></div>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
<section id="mudrovaxis-legitimacy" class="mudrovaxis-section py-5 mt-5 theme-section">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitda.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3>{!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}</h3>
        <p>{!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}</p>

        <h5 class="mudrovaxis-subtitle">{!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}</h5>

        <div class="mudrovaxis-attributes">
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor1') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor2') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor3') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor4') }}</div>
        </div>

        <!-- Button -->
        <div class="mt-4">
          <a href="#register" class="btn btn-primary btn-lg" style="background: var(--themeColor); border-color: var(--themeColor);">{{ __('legitimacy.cta') }}</a>
        </div>
      </div>

    </div>
  </div>
</section>

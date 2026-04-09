<section  class="py-5 registration-hu">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 display-6">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>
	<div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-person-plus fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step1_title') }}</h5>
          <p class="small text-muted">{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-envelope-check fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step2_title') }}</h5>
          <p class="small text-muted">{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-wallet2 fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step3_title') }}</h5>
          <p class="small text-muted">{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-card h-100 text-center p-4 theme-card">
    <div class="icon-wrapper mb-3"><i class="bi bi-graph-up-arrow fs-2 theme-icon"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step4_title') }}</h5>
          <p class="small text-muted">{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>


<section  class="mudrovaxis-app py-5 registration-hu">
  <div class="container text-center">
    <div class="row g-5 align-items-center">
      <div class="col-md-6 text-md-start text-center">
         <h3 class="mudrovaxis-title mb-4 theme-heading">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>
        <p class="mudrovaxis-text">{{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}</p>
      </div>

      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper mb-4">
          <img src="{{ asset('images/bitcoinhu.png') }}" 
               class="mudrovaxis-img img-fluid shadow-lg rounded-4" 
               alt="Mudrovaxis Trading">
        </div>
      </div>
    </div>

    <div class="mt-4">
      <a href="#register" class="btn btn-primary btn-lg" style="background: var(--themeColor); border-color: var(--themeColor);">{{ __('mudrovaxis_app.button') }}</a>
    </div>
  </div>
</section>
<hr/>


<section  class="py-5 registration-hu">
  <div class="container">
      <h2 class="text-center fw-bold mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>
    <div class="row g-4">
      <!-- First 3 Cards -->
      <div class="col-md-4">
        <div class="benefit-card text-center p-4 theme-card">
          <div class="benefit-icon mb-3 theme-icon">
            <i class="bi bi-ui-checks"></i>
          </div>
          <h5 class="fw-bold">{{ __('benefits.benefit1_title') }}</h5>
<p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        
		</div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card text-center p-4 theme-card">
          <div class="benefit-icon mb-3 theme-icon">
            <i class="bi bi-wallet2"></i>
          </div>
          <h5 class="fw-bold">{{ __('benefits.benefit2_title') }}</h5>
<p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card text-center p-4 theme-card">
          <div class="benefit-icon mb-3 theme-icon">
            <i class="bi bi-cpu-fill"></i>
          </div>
          <h5 class="fw-bold">{{ __('benefits.benefit3_title') }}</h5>
<p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- New 3 Cards -->
    <div class="col-md-4">
  <div class="benefit-card text-center p-4 theme-card">
    <div class="benefit-icon mb-3 theme-icon">
      <i class="bi bi-graph-up-arrow"></i> 
    </div>
    <h5 class="fw-bold">{{ __('security.benefit1_title') }}</h5>
<p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
  </div>
</div>

<div class="col-md-4">
  <div class="benefit-card text-center p-4 theme-card">
    <div class="benefit-icon mb-3 theme-icon">
      <i class="bi bi-shield-lock-fill"></i> 
    </div>
    <h5 class="fw-bold">{{ __('security.benefit2_title') }}</h5>
 <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
  </div>
</div>

<div class="col-md-4">
  <div class="benefit-card text-center p-4 theme-card">
    <div class="benefit-icon mb-3 theme-icon">
      <i class="bi bi-shield-exclamation"></i> 
    </div>
    <h5 class="fw-bold">{{ __('security.benefit3_title') }}</h5>
  <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
  </div>
</div>

    </div>
  </div>
</section>
<hr/>
<section id="mudrovaxis-legitimacy" class=" py-5 registration-hu">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legithu.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3>{!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}</h3>
        <p>{!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}</p>

        <h5 class="mudrovaxis-subtitle">{!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}</h5>

      <div id="legitimacy-hu-icons" class="mudrovaxis-attributes">
  <div class="mudrovaxis-item">
    <span class="hu-check-icon"><i class="bi bi-check-lg"></i></span>
    {{ __('legitimacy.factor1') }}
  </div>

  <div class="mudrovaxis-item">
    <span class="hu-check-icon"><i class="bi bi-check-lg"></i></span>
    {{ __('legitimacy.factor2') }}
  </div>

  <div class="mudrovaxis-item">
    <span class="hu-check-icon"><i class="bi bi-check-lg"></i></span>
    {{ __('legitimacy.factor3') }}
  </div>

  <div class="mudrovaxis-item">
    <span class="hu-check-icon"><i class="bi bi-check-lg"></i></span>
    {{ __('legitimacy.factor4') }}
  </div>
</div>


        <!-- Button -->
        <div class="mt-4">
  <a href="#register" class="btn btn-hu-primary btn-lg">
    {{ __('legitimacy.cta') }}
  </a>
</div>

      </div>

    </div>
  </div>
</section>

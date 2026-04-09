<section id="mudrovaxis-registration" class="hero-nl">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 display-6">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>
	<div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div >
   <div><i class="bi bi-person-plus"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step1_title') }}</h5>
          <p >{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div >
    <div><i class="bi bi-envelope-check"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step2_title') }}</h5>
          <p >{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div >
    <div><i class="bi bi-cash-stack"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step3_title') }}</h5>
          <p >{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div >
   <div><i class="bi bi-graph-up-arrow"></i></div>

          <h5 class="fw-bold mb-3">{{ __('registration.step4_title') }}</h5>
          <p >{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>


<section  class="hero-nl">
  <div class="container text-center">
    <div class="row g-5 align-items-center">
    <div class="col-md-6 text-md-start text-center mudrovaxis-app-nl">

  <h3 class="mudrovaxis-app-nl-heading">
    {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="mudrovaxis-app-nl-text">
    {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
  </p>

</div>


      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper mb-4">
          <img src="{{ asset('images/bitcoinnl.png') }}" 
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


<section  class="py-5 hero-nl">
  <div class="container">
      <h2 class="benefits-nl-heading">
  {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
</h2>

    <div class="row g-4">
      <!-- First 3 Cards -->
      <div class="col-md-4">
        <div class="benefit-card text-center p-4 theme-card">
          <div class="benefit-icon mb-3 theme-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5 class="fw-bold">{{ __('benefits.benefit1_title') }}</h5>
<p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card text-center p-4 theme-card">
          <div class="benefit-icon mb-3 theme-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5 class="fw-bold">{{ __('benefits.benefit2_title') }}</h5>
<p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefit-card text-center p-4 theme-card">
          <div class="benefit-icon mb-3 theme-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5 class="fw-bold">{{ __('benefits.benefit3_title') }}</h5>
<p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- New 3 Cards -->
    <div class="col-md-4">
  <div class="benefit-card text-center p-4 theme-card">
    <div class="benefit-icon mb-3 theme-icon">
      <i class="bi bi-bar-chart-line"></i> 
    </div>
    <h5 class="fw-bold">{{ __('security.benefit1_title') }}</h5>
<p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
  </div>
</div>

<div class="col-md-4">
  <div class="benefit-card text-center p-4 theme-card">
    <div class="benefit-icon mb-3 theme-icon">
      <i class="bi bi-shield-check"></i> 
    </div>
    <h5 class="fw-bold">{{ __('security.benefit2_title') }}</h5>
 <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
  </div>
</div>

<div class="col-md-4">
  <div class="benefit-card text-center p-4 theme-card">
    <div class="benefit-icon mb-3 theme-icon">
      <i class="bi bi-exclamation-triangle"></i> 
    </div>
    <h5 class="fw-bold">{{ __('security.benefit3_title') }}</h5>
  <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
  </div>
</div>

    </div>
  </div>
</section>
<hr/>
<section id="mudrovaxis-legitimacy" class="hero-nl">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitnl.png') }}" 
             class="mudrovaxis-img img-fluid shadow-lg rounded-4" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6 legitimacy-nl">

  <h3 class="legitimacy-nl-heading">
    {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="legitimacy-nl-text">
    {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="legitimacy-nl-text">
    {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
  </p>

  <h5 class="legitimacy-nl-subheading">
    {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
  </h5>

  <div class="legitimacy-nl-points">
    <div class="legitimacy-nl-item">
      <i class="bi bi-shield-check"></i>
      {{ __('legitimacy.factor1') }}
    </div>

    <div class="legitimacy-nl-item">
      <i class="bi bi-lock-fill"></i>
      {{ __('legitimacy.factor2') }}
    </div>

    <div class="legitimacy-nl-item">
      <i class="bi bi-bank"></i>
      {{ __('legitimacy.factor3') }}
    </div>

    <div class="legitimacy-nl-item">
      <i class="bi bi-clipboard-check"></i>
      {{ __('legitimacy.factor4') }}
    </div>
  </div>

  <!-- Button -->
  <div class="mt-4">
    <a href="#register" class="btn btn-nl-primary btn-lg">
      {{ __('legitimacy.cta') }}
    </a>
  </div>

</div>


    </div>
  </div>
</section>

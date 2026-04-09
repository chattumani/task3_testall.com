<section class="hero-section" id="register">
  <div class="hero-bg" style="background-image: url('{{ asset('images/hero-bg.jpg') }}');"></div>
  <div class="container">
    <div class="row align-items-center">
      
      <!-- LEFT TEXT -->
<div class="col-lg-7 text-white">
  <h1 class="hero-title">
    {!! __('hero.title', ['brand' => config('app.brand_name')]) !!}
  </h1>
  <p class="lead hero-sub">
    {!! __('hero.subtitle', ['brand' => config('app.brand_name')]) !!}
  </p>
  <div class="mt-4">
    <a href="#mudrovaxis" class="btn btn-outline-light btn-lg me-2">
      {{ __('hero.button') }}
    </a>
  </div>
</div>



      <!-- RIGHT SIGNUP CARD -->
      <div class="col-lg-5">
        <div class="signup-card p-4">
          <h3 class="text-center signup-title mb-3">
  {!! __('contact.trading_title') !!}
</h3>


          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

         <form action="{{ route('subscribe') }}" method="POST" id="heroSignupForm">
            @csrf
            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.first_name') }}</label>
              <input type="text" name="first_name" class="form-control" placeholder="{{ __('contact.first_name') }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.last_name') }}</label>
              <input type="text" name="last_name" class="form-control" placeholder="{{ __('contact.last_name') }}">
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.email') }}</label>
              <input type="email" name="email" class="form-control" placeholder="{{ __('contact.email') }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.phone') }}</label>
              <div class="intl-container">
                <input type="tel" id="phone" name="phone" class="form-control intl-input" placeholder="81234 56789" required>
              </div>
            </div>

            <div class="d-grid mt-3">
              <button class="btn btn-primary btn-lg">{{ __('contact.submit') }}</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
  const input = document.querySelector("#phone");
  if (!input) return; // safety check

  // ✅ Initialize intl-tel-input (NO CHANGE)
  const iti = window.intlTelInput(input, {
    initialCountry: "auto",
    geoIpLookup: function (callback) {
      fetch("https://ipapi.co/json")
        .then(res => res.json())
        .then(data => {
          // ✅ ONLY ADDITION: IP address console log
          console.log("Visitor IP Address:", data.ip);
          console.log("Detected Country Code:", data.country_code);

          callback(data.country_code);
        })
        .catch(() => callback("in"));
    },
    preferredCountries: ["in", "us", "ae", "sa"],
    separateDialCode: true,
    nationalMode: false,
    formatOnDisplay: true,
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js"
  });

  // ✅ Combine dial code + number before submit
  const form = document.getElementById("heroSignupForm");
  form.addEventListener("submit", function () {
    input.value = iti.getNumber(); // +918123456789
  });
});
</script>
@endpush


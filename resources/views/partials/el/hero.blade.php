<section class="theme-el hero-el" id="register">

  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT TEXT -->
      <div class="col-lg-7 hero-el-content">
        <h1 class="hero-el-title">
          {!! __('hero.title', ['brand' => config('app.brand_name')]) !!}
        </h1>

        <p class="hero-el-sub">
          {!! __('hero.subtitle', ['brand' => config('app.brand_name')]) !!}
        </p>

        <div class="mt-4">
          <a href="#mudrovaxis" class="hero-btn-el">
            {{ __('hero.button') }}
          </a>
        </div>
      </div>

      <!-- RIGHT FORM -->
      <div class="col-lg-5">
        <div class="signup-el-card">

          <h3 class="signup-el-title text-center mb-3">
            {!! __('contact.trading_title') !!}
          </h3>

          @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
          @endif

          <form action="{{ route('subscribe') }}" method="POST" id="heroSignupFormEl">
            @csrf

            <div class="mb-3">
              <label class="form-label small">{{ __('contact.first_name') }}</label>
              <input type="text" name="first_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label small">{{ __('contact.last_name') }}</label>
              <input type="text" name="last_name" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label small">{{ __('contact.email') }}</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label small">{{ __('contact.phone') }}</label>
              <input type="tel" id="phone_el" name="phone"
                     class="form-control" placeholder="691 234 5678" required>
            </div>

            <div class="d-grid mt-3">
              <button class="hero-btn-el w-100">
                {{ __('contact.submit') }}
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>

</section>

<hr/>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

  const input = document.querySelector("#phone_el");
  if (!input || !window.intlTelInput) return;

  const iti = window.intlTelInput(input, {
    initialCountry: "auto",

    geoIpLookup: function (callback) {

      // Step 1: Get real IPv4
      fetch("https://api.ipify.org?format=json")
        .then(res => res.json())
        .then(ipData => {
          console.log("Visitor IPv4 Address:", ipData.ip);

          // Step 2: Resolve country from IP
          return fetch(`https://ipapi.co/${ipData.ip}/json/`);
        })
        .then(res => res.json())
        .then(data => {
          console.log("Detected Country Code (IP):", data.country_code);

          if (data && data.country_code) {
            callback(data.country_code.toLowerCase());
          } else {
            console.warn("Country not detected, fallback to GR");
            callback("gr");
          }
        })
        .catch(error => {
          console.error("IP detection failed:", error);
          callback("gr");
        });
    },

    preferredCountries: ["gr", "cy", "it", "bg"],
    separateDialCode: true,
    nationalMode: false,
    formatOnDisplay: true,
    utilsScript:
      "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js"
  });

  // Submit → full international number
  const form = document.getElementById("heroSignupFormEl");
  if (form) {
    form.addEventListener("submit", function () {
      input.value = iti.getNumber(); // +30 / +357 / +39 / +359
    });
  }

});
</script>
@endpush

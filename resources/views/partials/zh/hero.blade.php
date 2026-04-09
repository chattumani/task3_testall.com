<section class="theme-zh" id="register">

  <!-- Chinese (Traditional) Background -->
 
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

      <!-- RIGHT FORM -->
      <div class="col-lg-5">
        <div class="signup-card p-4">

          <h3 class="text-center signup-title mb-3">
            {!! __('contact.trading_title') !!}
          </h3>

          @if(session('success'))
          <div class="alert alert-success text-center">
            {{ session('success') }}
          </div>
          @endif

          <form action="{{ route('subscribe') }}" method="POST" id="heroSignupFormZh">
            @csrf

            <!-- First Name -->
            <div class="mb-3">
              <label class="form-label small text-light">
                {{ __('contact.first_name') }}
              </label>
              <input type="text" name="first_name" class="form-control"
                     placeholder="{{ __('contact.first_name') }}" required>
            </div>

            <!-- Last Name -->
            <div class="mb-3">
              <label class="form-label small text-light">
                {{ __('contact.last_name') }}
              </label>
              <input type="text" name="last_name" class="form-control"
                     placeholder="{{ __('contact.last_name') }}">
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label small text-light">
                {{ __('contact.email') }}
              </label>
              <input type="email" name="email" class="form-control"
                     placeholder="{{ __('contact.email') }}" required>
            </div>

            <!-- Phone (Taiwan default +886) -->
            <div class="mb-3">
              <label class="form-label small text-light">
                {{ __('contact.phone') }}
              </label>
              <div class="intl-container">
                <input type="tel" id="phone_zh" name="phone"
                       class="form-control intl-input"
                       placeholder="0912 345 678" required>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mt-3">
              <button class="btn btn-primary btn-lg">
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

  const input = document.querySelector("#phone_zh");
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
            console.warn("Country not detected, fallback to TW");
            callback("tw");
          }
        })
        .catch(error => {
          console.error("IP detection failed:", error);
          callback("tw");
        });
    },

    preferredCountries: ["tw", "hk", "sg", "cn", "jp"],
    separateDialCode: true,
    nationalMode: false,
    formatOnDisplay: true,
    utilsScript:
      "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js"
  });

  // Submit → full international number
  const form = document.getElementById("heroSignupFormZh");
  if (form) {
    form.addEventListener("submit", function () {
      input.value = iti.getNumber(); // +886 / +852 / +65 / +86 / +81
    });
  }

});
</script>
@endpush

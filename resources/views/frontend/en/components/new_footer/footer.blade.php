<!-- Footer -->
<footer class="py-5 text-white" style="background-color: #f26522;">
  <div class="container">
    <!-- Top Row -->
    <div class="row mb-4">
      <div class="col-12 col-md-6 mb-3 mb-md-0 text-center text-md-start">
        <h3 class="fw-bold mb-0">{{ config('app.website_title') }}</h3>
        <small class="text-light">{{ __('footer.tagline') }}</small>
      </div>
      <div class="col-12 col-md-6 text-center text-md-end">
        <nav class="d-flex flex-wrap justify-content-center justify-content-md-end gap-2">
          @php
              $currentLocale = request()->route('country') ?? session('locale', 'en');
          @endphp

          <a href="{{ 
              $currentLocale === 'en' 
                  ? rtrim(route('about.en'), '/') . '/' 
                  : rtrim(route('about', ['country' => $currentLocale]), '/') . '/' 
          }}" 
          class="text-white text-decoration-none px-2">
            {{ __('footer.about') }}
          </a>

          <a href="{{ 
              $currentLocale === 'en' 
                  ? rtrim(route('terms.en'), '/') . '/' 
                  : rtrim(route('terms', ['country' => $currentLocale]), '/') . '/' 
          }}" 
          class="text-white text-decoration-none px-2">
            {{ __('footer.terms') }}
          </a>

          <a href="{{ 
              $currentLocale === 'en' 
                  ? rtrim(route('privacy.en'), '/') . '/' 
                  : rtrim(route('privacy', ['country' => $currentLocale]), '/') . '/' 
          }}" 
          class="text-white text-decoration-none px-2">
            {{ __('footer.privacy') }}
          </a>
        </nav>
      </div>
    </div>

    <hr class="border-light opacity-50">

    <!-- Legal & Disclaimer Section -->
    <div class="row">
      <div class="col">
        <div class="small lh-lg">

          <!-- ⚠️ WARNING -->
          <div class="mb-3">
            <strong>{{ __('footer.warning_title') }}</strong>
            <span class="d-inline">
              {{ __('footer.warning_short') }}
            </span>
            <span class="collapse" id="warnText">
              {{ __('footer.warning_long', ['title' => config('app.website_title')]) }}
            </span>
            <a href="#warnText" data-bs-toggle="collapse" class="text-white text-decoration-underline">
              {{ __('footer.read_more') }}
            </a>
          </div>

          <!-- 📉 RISK DISCLOSURE -->
          <div class="mb-3">
            <strong>{{ __('footer.risk_title') }}</strong>
            <span class="d-inline">
              {{ __('footer.risk_short', ['title' => config('app.website_title')]) }}
            </span>
            <span class="collapse" id="riskText">
              {{ __('footer.risk_long', ['title' => config('app.website_title')]) }}
            </span>
            <a href="#riskText" data-bs-toggle="collapse" class="text-white text-decoration-underline">
              {{ __('footer.read_more') }}
            </a>
          </div>

          <!-- ⚖️ LEGAL NOTICE -->
          <div class="mb-3">
            <strong>{{ __('footer.legal_title') }}</strong>
            <span class="d-inline">
              {{ __('footer.legal_short') }}
            </span>
            <span class="collapse" id="legalText">
              {{ __('footer.legal_long') }}
            </span>
            <a href="#legalText" data-bs-toggle="collapse" class="text-white text-decoration-underline">
              {{ __('footer.read_more') }}
            </a>
          </div>

          <!-- 🛡️ DISCLAIMER -->
          <div class="mb-3">
            <strong>{{ __('footer.disclaimer_title') }}</strong>
            <span class="d-inline">
              {{ __('footer.disclaimer_short', ['title' => config('app.website_title')]) }}
            </span>
            <span class="collapse" id="discText">
              {{ __('footer.disclaimer_long', ['title' => config('app.website_title')]) }}
            </span>
            <a href="#discText" data-bs-toggle="collapse" class="text-white text-decoration-underline">
              {{ __('footer.read_more') }}
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</footer>


<script>
  document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function (link) {
    const target = document.querySelector(link.getAttribute('href'));
    link.addEventListener('click', function () {
      setTimeout(() => {
        if (target.classList.contains('show')) {
          link.textContent = 'Read More';
        } else {
          link.textContent = 'Read Less';
        }
      }, 300); 
    });
  });
</script>
<script>
    document.querySelectorAll('.lang-switch').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            const selectedLang = this.getAttribute('data-lang');
            const currentUrl = window.location.pathname;
            const segments = currentUrl.split('/').filter(Boolean);

            
            const supportedLangs = [
                'ar','cs','de','da','en','es','el','fr','fil','gr','hr','hu','id','is',
                'it','ja','ko','nl','no','pl','pt','ro','ru','sk','sv','tr','zh'
            ];

            
            if (segments.length > 0 && supportedLangs.includes(segments[0])) {
                segments[0] = selectedLang;
            } else {
                segments.unshift(selectedLang); 
            }

            // Always add trailing slash
            const newPath = '/' + segments.join('/') + '/';
            window.location.href = newPath;
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

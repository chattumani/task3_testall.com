<!-- Footer -->
<footer class="py-5 text-white" style="background-color: #f26522;">
  <div class="container">
    <!-- Top Row -->
  <div class="row mb-4">
  <div class="col-12 col-md-6 mb-3 mb-md-0 text-center text-md-start">
    <h3 class="fw-bold mb-0"> {{ config('app.website_title') }}</h3>
    <small class="text-light">Empowering Smarter Financial Decisions</small>
  </div>
  <div class="col-12 col-md-6 text-center text-md-end">
    <nav class="d-flex flex-wrap justify-content-center justify-content-md-end gap-2">
    @php
        $currentLocale = request()->route('country') ?? session('locale', 'en');
    @endphp

   <a href="{{ 
        $currentLocale === 'en' 
            ? rtrim(route('about.en'), '/') . '/'   // Top-level route for English
            : rtrim(route('about', ['country' => $currentLocale]), '/') . '/' 
    }}" 
    class="text-white text-decoration-none px-2">
    About Us
</a>


		<a href="{{ 
        $currentLocale === 'en' 
            ? rtrim(route('terms.en'), '/') . '/' 
            : rtrim(route('terms', ['country' => $currentLocale]), '/') . '/' 
    }}" 
    class="text-white text-decoration-none px-2">
    Terms
</a>

<a href="{{ 
        $currentLocale === 'en' 
            ? rtrim(route('privacy.en'), '/') . '/' 
            : rtrim(route('privacy', ['country' => $currentLocale]), '/') . '/' 
    }}" 
    class="text-white text-decoration-none px-2">
    Privacy
</a>


      
    </nav>
  </div>
</div>


    <hr class="border-light opacity-50">

    <!-- Legal & Disclaimer Section -->
    <div class="row">
      <div class="col">
        <div class="small lh-lg">

          <!-- Section -->
         <!-- WARNING Section -->
<div class="mb-3">
  <strong>⚠️ WARNING:</strong>
  <span class="d-inline">
    Engaging in trading FX, CFDs, and Cryptocurrencies involves significant speculation, carries a level of risk that cannot be ignored, and may not be appropriate for every investor.
  </span>
  <span class="collapse" id="warnText">
    There is a possibility that you could lose a portion or all of your invested funds, thus you should avoid using any funds that you are not prepared to lose. Please review the risk disclosure provided below.  {{ config('app.website_title') }} does not earn or incur losses based on your trading activities and operates purely as a service provider.  {{ config('app.website_title') }} is not a financial services entity and is not authorized to provide financial advice. As such,  {{ config('app.website_title') }} is not responsible for any losses incurred through or related to this informational website.
  </span>
  <a href="#warnText" data-bs-toggle="collapse" class="text-white text-decoration-underline">Read More</a>
</div>


          <!-- Section -->
         <div class="mb-3">
  <strong>📉 RISK DISCLOSURE:</strong>
  <span class="d-inline">
     {{ config('app.website_title') }} accepts no responsibility for any loss or damage resulting from reliance on the data contained within this website.
  </span>
  <span class="collapse" id="riskText">
    this encompasses educational content, price quotes, charts, and analyses. Please acknowledge and seek expert advice concerning the risks tied to trading in the financial markets; never invest more capital than you can afford to lose. The risks associated with FX, CFDs, and Cryptocurrencies may not be fit for every investor.  {{ config('app.website_title') }} does not hold responsibility for any trading losses you may encounter due to the use of or conclusions drawn from the information hosted on this site.
  </span>
  <a href="#riskText" data-bs-toggle="collapse" class="text-white text-decoration-underline">Read More</a>
</div>


          <!-- Section -->
          <!-- ⚖️ LEGAL NOTICE -->
<div class="mb-3">
  <strong>⚖️ LEGAL NOTICE:</strong>
  <span class="d-inline">
   Without limiting the aforementioned, you recognize that laws concerning financial activities differ globally, and it is up to you to ensure compliance with any law, regulation, or guideline applicable in your country of residence regarding site usage.
  </span>
  <span class="collapse" id="legalText">
    For clarity, the fact that you can access our site does not imply that our services and/or your activities via the site are lawful under the laws, regulations, or directives relevant to your country of residence. It is illegal to solicit US residents to buy and sell commodity options, even when referred to as "prediction" contracts, unless they are listed for trade and are traded on a CFTC-registered exchange unless exempt by law. The UK Financial Conduct Authority has instituted a policy statement PS20/10, which bans the sale, promotion, and distribution of CFDs on Cryptocurrency assets. It prohibits the circulation of marketing materials related to the distribution of CFDs and other financial products based on Cryptocurrencies aimed at UK residents. Providing trading services involving any MiFID II financial instruments is forbidden in the EU unless authorized/licensed by the appropriate authorities and/or regulators. Be advised that we may earn advertising fees for users who choose to open an account with our partner advertisers through the advertisers' websites. We employ cookies on your computer to enhance your experience when visiting this site. You may modify cookie settings on your computer at your discretion. Your use of this website signifies your acceptance of these terms.

  </span>
  <a href="#legalText" data-bs-toggle="collapse" class="text-white text-decoration-underline">Read More</a>
</div>

<!-- 🛡️ DISCLAIMER -->
<div class="mb-3">
  <strong>🛡️ DISCLAIMER:</strong>
  <span class="d-inline">
    Please note that the names featured on our website, including but not limited to  {{ config('app.website_title') }}, are strictly for marketing and illustrative endeavors.
  </span>
  <span class="collapse" id="discText">
    These names do not signify or imply the existence of specific entities, service providers, or real individuals. Furthermore, the images and/or videos displayed on our site are purely promotional and utilize professional actors. These actors are not actual users, clients, or traders, and their portrayals should not be seen as endorsements or representations of real-life experiences. All content provided is intended solely for illustrative purposes and should not be interpreted as factual or as forming any legally binding relationship.'
  </span>
  <a href="#discText" data-bs-toggle="collapse" class="text-white text-decoration-underline">Read More</a>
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
      }, 300); // wait for animation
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

            
            if (segments.length > 0 && segments[0].length === 2) {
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

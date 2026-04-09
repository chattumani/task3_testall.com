</main>
</div>
</div>

<div class="site-footer">



    <div class="footer-bottom">
        <div class="uk-container">

            <div class="uk-grid-large uk-child-width-1-4@s" uk-grid>

                <div>
                    <a class="logo" href="{{ route('home', $country) }}">{{ $website_title }}</a>
                </div>

                <div>
                  <div class="gb-container gb-container-01729327">
                      <h5 class="gb-headline gb-headline-a810c94c gb-headline-text">
                          <strong>{{ $website_title }}</strong><br> {{ aiTrans('Niveau 37 & 40, Ocean Financial Centre, 10 Collyer Quay, Singapore 049315') }}
                      </h5>
                  </div>
              </div>



                <div>
               
                                    
                                    
                                    
                    </div>
                </div>

            </div>


        </div>
    </div>


</div>

</body>
<script src="{{ asset('frontend/assets/da/dist') }}/js/uikit.min.js"></script>
<script src="{{ asset('frontend/assets/da/dist') }}/js/jquery-3.1.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>


</main>
</div>
</div>

<div class="site-footer">

  <div class="gb-shape gb-shape-1"><svg class="shape shape-top shape80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 211.2" preserveAspectRatio="none">
      <path d="M600 188.4C321.1 188.4 84.3 109.5 0 0v211.2h1200V0c-84.3 109.5-321.1 188.4-600 188.4z"></path>
    </svg></div>

  <div class="uk-container">

    <div class="footer-cta">
      <div uk-grid>
        <div class="uk-width-expand@s">
          <h2>Aloita nyt!</h2>
        </div>
        <div class="uk-width-auto@s">
          <a class="cu-button" href="{{ route('home', $country) }}"><strong>turvallinen rekisteröinti</strong></a>
        </div>
      </div>
    </div>


    <div class="footer-top uk-margin-large-top">
      <div class="uk-grid-small uk-text-center uk-text-left@s" uk-grid>
        <div class="uk-width-1-3@s">
          <div class="footer-widget">
            <h3 class="footer-heaing">Yhteystiedot</h3>
            <p>Ota yhteyttä, autamme mielellämme!</p>

            <p><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 384 512">
                  <path fill="currentColor" d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path>
                </svg></span>
              <span>WeWork 8 Cross Street: 8, Cross Street 048424</span>
            </p>

     
          </div>
        </div>

        <div class="uk-width-1-3@s">
          <div class="footer-widget">
            <h3 class="footer-heaing">Verkkosivusto</h3>
            <ul>
              <li>
                <a href="{{ route('about', $country) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Tietoa meistä</a>
              </li>
              <li>
                <a href="{{ route('home', $country) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Etusivu</a>
              </li>
              {{-- <li>
                <a href="kirjaudu-sisaan.php"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Kirjaudu sisään</a>
              </li> --}}
              <li>
                <a href="{{ route('contact', $country) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Ota yhteyttä</a>
              </li>
            </ul>

          </div>
        </div>

        <div class="uk-width-expand@s">
          <div class="footer-widget">
            <ul class="ul2">
              <li>
                <a href="{{ route('privacy', $country) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Tietosuojakäytäntö</a>
              </li>
              <li>
                <a href="{{ route('terms', $country) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Ehdot ja edellytykset</a>
              </li>
            </ul>
          </div>
        </div>

      </div>
    </div>

  </div>

  <div class="footer-bottom uk-text-center uk-text-left@s">
    <div class="uk-container">
      <div class="copyright">© 2025 {{ $website_title }}</div>
    </div>
  </div>
</div>

</body>
<script src="{{ asset('frontend/assets/fi/dist') }}/js/uikit.min.js"></script>
<script src="{{ asset('frontend/assets/fi/dist') }}/js/jquery-3.1.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
  const input = document.querySelector("#phone");
  window.intlTelInput(input, {
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
  });
</script>
<script src="{{ asset('frontend/assets/fi/dist') }}/js/init.js"></script>

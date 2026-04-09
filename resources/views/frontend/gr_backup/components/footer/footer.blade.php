</main>
</div>
</div>

<div class="site-footer">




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

    


    <div class="footer-top uk-margin-large-top">
      <div class="uk-grid-small uk-text-center uk-text-left@s" uk-grid>
        <div class="uk-width-1-3@s">
          <div class="footer-widget">
            <h3 class="footer-heaing">Contact Information</h3>
            <p>Contact us, we're happy to help!</p>

            <p><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 384 512">
               

     
          </div>
        </div>

        <div class="uk-width-1-3@s">
          <div class="footer-widget">
            <h3 class="footer-heaing">Website</h3>
            <ul>
              <li>
                <a href="{{ route('about', ) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>About Us</a>
              </li>
              <li>
                <a href="{{ route('home', ) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Home</a>
              </li>
              {{-- <li>
                <a href="kirjaudu-sisaan.php"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Kirjaudu sisään</a>
              </li> --}}
              <li>
                <a href="{{ route('contact', ) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Contact Us</a>
              </li>
            </ul>

          </div>
        </div>

        <div class="uk-width-expand@s">
          <div class="footer-widget">
            <ul class="ul2">
              <li>
                <a href="{{ route('privacy', ) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Privacy Policy</a>
              </li>
              <li>
                <a href="{{ route('terms', ) }}"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                      <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span>Terms and Conditions</a>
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

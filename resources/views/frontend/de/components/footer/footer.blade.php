</main>
</div>
</div>

<div class="site-footer">
    <div class="uk-container">

        <div uk-grid>
            <div class="uk-width-expand@s">
                <div><a href="{{ route('home', $country) }}" class="logo">{{ $website_title }}</a></div>
            </div>
            <div class="uk-width-auto@s">
                <ul class="footer-nav">
                    <li class="nav_link"><a href="{{ route('home', $country) }}">{{ aiTrans('Startseite') }}</a></li>
                    <li class="nav_link"><a href="{{ route('about', $country) }}">{{ aiTrans('Über die Plattform') }}</a>
                    </li>
                    <li class="nav_link"><a href="{{ route('contact', $country) }}">{{ aiTrans('Kontakt Seite') }}</a>
                    </li>
                    {{-- <li class="nav_link"><a href="login.php">Anmeldung</a></li> --}}
                </ul>
            </div>
        </div>


    </div>

    <div class="footer-bottom uk-text-center uk-text-left@s">
        <div class="uk-container">

            <div class="uk-grid-small" uk-grid>

                <div class="uk-width-expand@s">
                    <div class="copyright">
                        {{ aiTrans('Urheberrechte© 2025 Alle Rechte vorbehalten [website_title]', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </div>
                </div>

                <div class="uk-width-auto@s order-1">
                    <ul class="footer-nav">
                        <li class="nav_link"><a
                                href="{{ route('privacy', $country) }}">{{ aiTrans('Datenschutzbestimmungen') }}</a>
                        </li>
                        <li class="nav_link"><a
                                href="{{ route('terms', $country) }}">{{ aiTrans('Bedingungen und Konditionen') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
<script src="{{ asset('frontend/assets/de/dist') }}/js/uikit.min.js"></script>
<script src="{{ asset('frontend/assets/de/dist') }}/js/jquery-3.1.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>
<script src="{{ asset('frontend/assets/de/dist') }}/js/init.js"></script>

</html>

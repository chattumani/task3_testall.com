</main>
</div>
</div>

<div class="site-footer">
    <div class="uk-container">
        <div class="footer-top">
            <div uk-grid>
                <div class="uk-width-expand@s">
                    <div><a href="{{ route('home', $country) }}" class="logo">{{$website_title}}</a></div>
                </div>
                <div class="uk-width-auto@s">
                    <ul class="footer-nav">
                        <li class="nav_link"><a href="{{ route('home', $country) }}">{{aiTrans('Thuis')}}</a></li>
                        <li class="nav_link"><a href="{{ route('about', $country) }}">{{aiTrans('Over')}}</a></li>
                        <li class="nav_link"><a href="{{ route('contact', $country) }}">{{aiTrans('Contact')}}</a></li>
                        {{-- <li class="nav_link"><a href="login.php">Inloggen</a></li> --}}
                    </ul>
                </div>
            </div>
        </div>
        <div class="uk-padding-small">
            <img class="uk-hidden@s" src="{{ asset('frontend/assets/nl/dist') }}/images/footer-mob.svg" alt="">
        </div>
    </div>
    <div class="footer-bottom uk-text-center uk-text-left@s">
        <div class="uk-container">
            <div class="uk-grid-small" uk-grid>
                <div class="uk-width-expand@s">
                    <div class="copyright">{{aiTrans('© 2025 Alle Rechten Voorbehouden door')}} <strong>{{ $website_title }}</strong></div>
                </div>
                <div class="uk-width-auto@s order-1">
                    <ul class="footer-nav">
                        <li class="nav_link"><a href="{{ route('terms', $country) }}">{{aiTrans('Voorwaarden')}}</a></li>
                        <li class="nav_link"><a href="{{ route('privacy', $country) }}">{{aiTrans('Privacybeleid')}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
<script src="{{ asset('frontend/assets/nl/dist') }}/js/uikit.min.js"></script>
<script src="{{ asset('frontend/assets/nl/dist') }}/js/jquery-3.1.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>
<script src="{{ asset('frontend/assets/nl/dist') }}/js/init.js"></script>

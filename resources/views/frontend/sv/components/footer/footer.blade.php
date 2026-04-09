<section class="footer sections-padding">
    <div class="container">
        <div class="footer-nav">
            <div class="footer-logo">
                <a href="{{ route('home', $country) }}" class="logo">{{$website_title}}</a>
            </div>
            <div class="footer-bar">
                <div class="footer-bar-menu">
                    <a class="footer-usage-item footer-terms" href="{{ route('terms', $country) }}">Villkor och best&auml;mmelser</a>
                    <a class="footer-usage-item footer-privacy" href="{{ route('privacy', $country) }}">{{aiTrans('Integritetspolicy')}}</a>
                </div>
            </div>
        </div>
    </div>
</section>
<div id="openModalLoading" class="modalDialog">
    <div>
        <div class="loading-spinner"></div>
    </div>
    <div class="loading-text">{{aiTrans('Anslutar dig till firman')}}</div>
</div><input type="checkbox" id="dialog-modal-check" class="dialog-modal-check">
{{-- <div class="dialog">
    <div role="document" class="dialog-container">
        <div class="column-content">
            <div>
                <div class="dialog-header">
                    Ansvarsfriskrivning:
                    <label for="dialog-modal-check" class="dialog-close-over">&#10005;</label>
                </div>
                <div class="dialog-content">
                    <div class="dialog-text-wrap">
                        <input type="checkbox" id="dialog-text-1">
                        <div class="dialog-text">
                            <div class="d-none d-lg-block">
                                <img loading="lazy" src="/imgs/risk/popup/sv/risk-d.webp" alt="Risk popup Desktop" width="1200" height="216">
                            </div>
                            <div class="d-none d-md-block d-lg-none">
                                <img loading="lazy" src="/imgs/risk/popup/sv/risk-t.webp" alt="Riskpopup Tablet" width="700" height="324">
                            </div>
                            <div class="d-md-none">
                                <img loading="lazy" src="/imgs/risk/popup/sv/risk-m.webp" alt="Risken popup Mobil" width="320" height="558">
                            </div>
                        </div>
                        <label for="dialog-text-1" class="dialog-text-more">L&auml;s mer</label>
                    </div>
                </div>
            </div>
            <div class="dialog-all-button-row">
                <label for="dialog-modal-check" class="risk-popup-btn">Jag f&ouml;rst&aring;r</label>
            </div>
        </div>
    </div>
</div> --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/mgalante/jquery.redirect@master/jquery.redirect.js"></script>
<script src="{{ asset('frontend/assets/sv/dist') }}/js/main.js"></script>
<script src="{{ asset('frontend/assets/sv/dist') }}/js/validator.js"></script>
<script src="{{ asset('frontend/assets/sv/dist') }}/js/api.js"></script>

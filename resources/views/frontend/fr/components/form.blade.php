<form action="#" class="submitForm-api" >

    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="alert alert-danger hidden" role="alert"></div>

    <div class="form-group">
        <input name="first_name" placeholder="Prénom" required>
        <div data-error-status="inactive" data-for-error="first_name">{{aiTrans('Votre prénom est trop court (au moins 2 caractères)')}}</div>
        <span data-check-icon="inactive" data-check-icon-for="first_name"><img
                src="{{ asset('frontend/assets/fr/assets') }}/form/check-icon.png" loading="lazy" alt="✔"></span>
    </div>

    <div class="form-group">
        <input id="form-first_name" name="last_name" placeholder="Nom de famille" required>
        <div data-error-status="inactive" data-for-error="last_name">{{aiTrans('Votre nom de famille est trop court (au moins 2 caractères)')}}</div>
        <span data-check-icon="inactive" data-check-icon-for="last_name"><img
                src="{{ asset('frontend/assets/fr/assets') }}/form/check-icon.png" loading="lazy" alt="✔"></span>
    </div>

    <div class="form-group">
        <input name="email" placeholder="Email" required type="email">
        <div data-error-status="inactive" data-for-error="email">{{aiTrans('Veuillez saisir votre actuelle adresse e-mail')}} (<a href="../cdn-cgi/l/email-protection.html" class="__cf_email__"
                data-cfemail="dabfa2bbb7aab6bf9abfb7bbb3b6f4b9b5b7">[email&#160;protected]</a>).
        </div>
        <span data-check-icon="inactive" data-check-icon-for="email"><img
                src="{{ asset('frontend/assets/fr/assets') }}/form/check-icon.png" loading="lazy" alt="✔"></span>
    </div>

    <div class="form-group">
        <input class="phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}">
    </div>

    <div class="form-group">
        <button type="submit" class="main-form-btn">INSCRIPTION</button>
    </div>



</form>
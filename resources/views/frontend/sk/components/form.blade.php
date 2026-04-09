<div class="hero-form">
    <h2>Create an account</h2>
    <form class="main-form submitForm-api">
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->


        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="Krstné meno" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="Priezvisko" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="E-mail" required>
        </div>
        <div class="form-group">
            <input name="phone" class="uk-input phonejs" type="tel"
                placeholder="{{ aiTrans(getPlaceholder($country), $locale) }}" required>
        </div>
        <div class=" form-group">
            <input class="form-submit" value="Zistite viac" type="submit">
        </div>
    </form>
    <div class="tnc_text">
        <p>{{aiTrans('* By submitting you confirm that you’ve read and accepted the privacy policy and terms of conditions.')}}</p>
        <p>{{aiTrans('** By submitting this form, I agree to receive all marketing material by email, SMS and telephone.')}}</p>
        <p>{{aiTrans('*** All Trading carries risk.')}}</p>
    </div>
</div>

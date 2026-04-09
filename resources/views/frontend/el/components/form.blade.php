<form data-id="form" class="submitForm-api" data-lang="gr">
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="alert alert-danger hidden" role="alert"></div>

    <div class="form-group">
        <input id="first_name" name="first_name" placeholder="Όνομα" required>
        <div data-error-status="inactive" data-for-error="first_name">{{aiTrans('Το όνομά σας είναι πολύ μικρό (τουλάχιστον 2 χαρακτήρες)')}}</div>
        <span data-check-icon="inactive" data-check-icon-for="first_name"><img
                src="{{asset('frontend/assets/el/dist')}}/images/form/check-icon.png" loading="lazy" alt="✔"></span>
    </div>

    <div class="form-group">
        <input id="last_name" name="last_name" placeholder="Επώνυμο" required>
        <div data-error-status="inactive" data-for-error="last_name">{{aiTrans('Το επώνυμό σας είναι πολύ μικρό (τουλάχιστον 2 χαρακτήρες)')}}</div>
        <span data-check-icon="inactive" data-check-icon-for="last_name"><img
                src="{{asset('frontend/assets/el/dist')}}/images/form/check-icon.png" loading="lazy" alt="✔"></span>
    </div>

    <div class="form-group">
        <input id="email" data-validate="email" name="email" type="email" placeholder="Email" required>
        {{-- <div data-error-status="inactive" data-for-error="email">Εισάγετε την πραγματική
            διεύθυνση email σας (<a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                data-cfemail="74110c1519041811341119151d185a171b19">[email&#160;protected]</a>)
        </div> --}}
        <span data-check-icon="inactive" data-check-icon-for="email"><img
                src="{{asset('frontend/assets/el/dist')}}/images/form/check-icon.png" loading="lazy" alt="✔"></span>
    </div>

    <div class="form-group">
        {{-- <div class="intl-tel-input"> --}}
            {{-- <input class="area_code" name="area_code" type="hidden"> --}}
            <input class="phone phonejs" name="phone" type="text" placeholder="010 01234567" required>
        {{-- </div> --}}
    </div>

    <div class="form-group">
        <button type="submit" class="main-form-btn">ΕΓΓΡΑΦΗ</button>
    </div>

    <div class="form-bottom">
            <label for="checkboxAgree"><input id="checkboxAgree" name="checkboxAgree"
                type="checkbox">{{ aiTrans('Συμφωνώ να μοιράσω τα προσωπικά μου δεδομένα (πλήρες όνομα, διεύθυνση email και τηλεφωνικό νούμερο) με τους συνεργάτες του [website_title] για δικούς τους λόγους. Οι συνεργάτες του [website_title] είναι Εταιρείες Εκπαίδευσης Επενδύσεων.', $locale, ['website_title' => $website_title]) }}</label>
    </div>

</form>
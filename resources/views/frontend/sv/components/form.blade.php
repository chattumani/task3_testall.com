<form class="main-form submitForm-api">
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div role="alert" class="alert alert-danger d-none"></div>
    <div class="form-input-wrap"><input autocomplete="off" type="text" id="first_name" name="first_name"
            placeholder="F&ouml;rnamn" required value="" class="form-input" required>
        <div data-error-status="inactive" data-for-error="first_name">Ditt f&ouml;rnamn &auml;r f&ouml;r kort (minst 2
            tecken)</div><span data-check-icon="inactive" data-check-icon-for="first_name"><img
                src="{{ asset('frontend/assets/sv/dist') }}/images/check-icon.webp" loading="lazy" alt="&#10004;"
                width="900" height="520"></span>
    </div>
    <div class="form-input-wrap"><input autocomplete="off" type="text" id="last_name" name="last_name"
            placeholder="Efternamn" required value="" class="form-input" required>
        <div data-error-status="inactive" data-for-error="last_name">Ditt efternamn &auml;r f&ouml;r kort (minst 2
            bokst&auml;ver)</div><span data-check-icon="inactive" data-check-icon-for="last_name"><img
                src="{{ asset('frontend/assets/sv/dist') }}/images/check-icon.webp" loading="lazy" alt="&#10004;"
                width="900" height="520"></span>
    </div>
    <div class="form-input-wrap"><input data-validate="email" autocomplete="off" type="email" id="email"
            name="email" placeholder="E-post" required value="" class="form-input" required>
        <div data-error-status="inactive" data-for-error="email">Ange din riktiga e-postadress (<a
                href="/cdn-cgi/l/email-protection" class="__cf_email__"
                data-cfemail="4d283528203d28210d283d223e39632e2220">[email&#160;protected]</a>)
        </div><span data-check-icon="inactive" data-check-icon-for="email"><img
                src="{{ asset('frontend/assets/sv/dist') }}/images/check-icon.webp" loading="lazy" alt="&#10004;"
                width="900" height="520"></span>
    </div>
    <div class="form-input-wrap">
        <input  name="phone" type="text" class="phone phonejs" placeholder="Telefón , e.g.  0100 123 4567" required>

        <p id="phoneError" class="form-errors"></p>
    </div>
    <div class="form-button-wrap">
        <input class=" btn form-input form-button form-submit" value="Registrera&gt;&gt;" type="submit">
    </div>
    {{-- <div class="form-button-wrap"><button name="submitBtn" type="submit" 
            class="btn form-input form-button">Registrera&gt;&gt;</button></div> --}}

</form>

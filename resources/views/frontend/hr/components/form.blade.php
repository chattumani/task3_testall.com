<form class="uk-grid-small submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="first_name" type="text" placeholder="ime" required>
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="last_name" type="text" placeholder="Prezime" required>
        </div>
    </div>
    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="email" type="email" placeholder="elektronička pošta" required>
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input  class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        </div>
    </div>

    <div class=" uk-width-1-1@s">
        <div class="form_group">
            <input value="SAZNAJTE VIŠE" id="form_btn" class="main-form-btn" type="submit">
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_checkbox">
            <label for="checkboxAgree">
                <input id="checkboxAgree" name="i_agree" type="checkbox" data-gtm-form-interact-field-id="0"
                    >

                    {{ aiTrans(
                        'Slažem se s dijeljenjem mojih osobnih podataka (puno ime, adresa e-pošte i broj telefona) s partnerima
                        [website_title] za vlastite svrhe. Neposredni afinitetni partneri su tvrtke za investicijsko
                        obrazovanje.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                
            </label>
        </div>
    </div>
</form>

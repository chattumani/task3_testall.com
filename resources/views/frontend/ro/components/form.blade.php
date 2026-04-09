<form class="uk-grid-small submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="first_name" type="text" placeholder="nume" required>
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="last_name" type="text" placeholder="Nume de familie" required>
        </div>
    </div>
    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="email" type="email" placeholder="E-mail" required>
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input  name="phone" class="uk-input phonejs" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        </div>
    </div>

    <div class=" uk-width-1-1@s">
        <div class="form_group">
            <input value="AFLĂ MAI MULTE" id="form_btn" class="main-form-btn" type="submit">
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_checkbox">
            <label for="checkboxAgree">
                <input id="checkboxAgree" name="i_agree" type="checkbox" data-gtm-form-interact-field-id="0"
                    >

                    {{ aiTrans(
                        'Sunt de acord să partajez datele mele personale (numele complet, adresa de e-mail și numărul de telefon)
                        partenerilor de [website_title]  pentru propriile lor scopuri. Partenerii de afinitate imediată sunt
                        companii de educație investițională.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                
            </label>
        </div>
    </div>
</form>

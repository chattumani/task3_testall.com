<form class="uk-grid-small submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="first_name" type="text" placeholder="név" required>
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="last_name" type="text" placeholder="Vezetéknév" required>
        </div>
    </div>
    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input class="uk-input" name="email" type="email" placeholder="elektronikus levelezés" required>
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_group">
            <input  class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        </div>
    </div>

    <div class=" uk-width-1-1@s">
        <div class="form_group">
            <input value="TUDJ MEG TÖBBET" id="form_btn" class="main-form-btn" type="submit">
        </div>
    </div>

    <div class="uk-width-1-1@s">
        <div class="form_checkbox">
            <label for="checkboxAgree">
                <input id="checkboxAgree" name="i_agree" type="checkbox" data-gtm-form-interact-field-id="0"
                    >

                    {{ aiTrans(
                        'Hozzájárulok ahhoz, hogy személyes adataimat (teljes név, e-mail cím és telefonszám) megosszam
                        partnereivel [website_title] saját céljaikra. Az azonnali affinitási partnerek befektetési oktatási
                        társaságok.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                
            </label>
        </div>
    </div>
</form>

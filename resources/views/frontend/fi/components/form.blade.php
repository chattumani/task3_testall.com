<form class="uk-grid-small submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="first_name" type="text" placeholder="Fornavn" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="last_name" type="text" placeholder="Efternavn" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="email" type="email" placeholder="E-mail" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
    </div>

    <div class=" uk-width-1-1@s">
        <input class="btn-submit" value="REKISTERÖIDY NYT" type="submit">
    </div>

</form>
<p class="gb-headline gb-headline-711ae32e gb-headline-text">{{ aiTrans('Ved at klikke på tilmeld-knappen accepterer du [website_title] ‘s hjemmeside', $locale, ['website_title' => $website_title]) }} <a href="{{ route('privacy', $country) }}" data-type="page" data-id="4657">{{ aiTrans('Privatlivspolitik') }}</a> {{ aiTrans('og') }} <a href="{{ route('terms', $country) }}" data-type="page" data-id="4672">{{ aiTrans('vilkår og betingelser') }}</a>. {{ aiTrans('Dine personlige oplysninger vil blive givet til os, som du accepterer, at vi deler med vores tredjepartspartnere. Handel indebærer risiko, før du begynder at handle, anbefaler vi, at du udfører en grundig due diligence.') }}</p>

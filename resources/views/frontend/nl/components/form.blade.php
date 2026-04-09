<form class="uk-grid-xsmall submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="first_name" type="text" placeholder="Voornaam" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="last_name" type="text" placeholder="Achternaam" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="email" type="email" placeholder="Email" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
    </div>
    
    <div class=" uk-width-1-1@s">
        <input class="btn-submit" value="NU REGISTREREN" type="submit" required>
    </div>
</form>

<div class="stk-block-text stk-block">
    <p>*{{aiTrans('Door je persoonlijke gegevens hier in te voeren en op de knop NU REGISTREREN te klikken, ga je akkoord met en accepteer je de')}}<strong>
            <a href="{{ route('privacy', $country) }}">{{aiTrans('Privacybeleid')}} </a>
        </strong>en <strong>
            <a href="{{ route('terms', $country) }}">{{aiTrans('Algemene voorwaarden')}}</a>
        </strong>. </p>
    <p>*{{aiTrans('Uw persoonlijke gegevens kunnen worden gedeeld met derden die handelsdiensten leveren zoals bepaald in het Privacybeleid.')}}</p>
</div>

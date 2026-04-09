
<div class="hero-form">
    <h3>Maximieren Sie Ihre Gewinne mit {{$website_title}}</h3>
    <form class="uk-grid-small submitForm-api" uk-grid>
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="uk-width-1-1@s">
            <input class="uk-input"  name="first_name" type="text" placeholder="Geben Sie Ihren Vornamen ein" required>
        </div>
        <div class="uk-width-1-1@s">
            <input class="uk-input" name="last_name" type="text" placeholder="Geben Sie Ihren Nachnamen ein" required>
        </div>
        <div class="uk-width-1-1@s">
            <input class="uk-input" name="email" type="email" placeholder="Geben Sie Ihre E-Mail-Adresse ein" required>
        </div>
        <div class="uk-width-1-1@s">
            <input class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
                        </div>
                        <div class=" uk-width-1-1@s">
            <input value="BEITRETEN" class="submit-btn" type="submit">
        </div>
    </form>
    <ul>
        <li>
            Indem Sie hier Ihre persönlichen Daten eingeben und auf die Schaltfläche
            <b>Jetzt registrieren</b> Schaltfläche stimmen Sie der Website zu und
            Datenschutzbestimmungen
            und
            Bedingungen und Konditionen
        </li>
        <li>
            Ihre persönlichen Daten können an Dritte weitergegeben werden die
            Handelsdienstleistungen anbieten, wie in der Datenschutzerklärung der Website
            Politik.
        </li>
    </ul>
</div>
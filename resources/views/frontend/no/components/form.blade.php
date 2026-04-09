<div class="hero-form">
    <h2>Opprett en konto</h2>
    <form class="main-form submitForm-api">

        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="Fornavn" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="Etternavn" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="E-post" required>
        </div>
        <div class="form-group">
            <input  name="phone" class="uk-input phonejs" type="tel"
            placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        </div>
        <div class=" form-group">
            <input class="form-submit" value="Lære mer" type="submit">
        </div>
    </form>
    <div class="tnc_text">
        <p>{{aiTrans('* Ved å sende bekrefter du at du har lest og godtatt personvernregler og  vilkår for vilkår.')}}</p>
        <p>{{aiTrans('** Ved å sende inn dette skjemaet godtar jeg å motta alt markedsføringsmateriell på e-post, SMS og telefon.')}}</p>
        <p>{{aiTrans('*** All handel medfører risiko.')}}</p>
    </div>
</div>

<div class="hero-form">
    <h2>Crea un account</h2>

    <form class="main-form uk-grid-small submitForm-api" uk-grid>
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="Nome" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="Cognome" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="Email" required>
        </div>
        <div class="form-group">
            <input  name="phone" class="uk-input phonejs" type="tel"
            placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        </div>
        <div class=" form-group">
            <input class="form-submit " value="Saperne di più" type="submit">
        </div>
    </form>
    <div class="tnc_text">
        <p>* {{aiTrans('Inviando confermi di aver letto e accettato il')}} <a rel="nofollow" href="{{ route('privacy', $country) }}"
                target="_blank" class="term-link">{{aiTrans('informativa sulla privacy')}}</a> e <a rel="nofollow" class="term-link"
                href="{{ route('terms', $country) }}" target="_blank">{{aiTrans('termini delle condizioni.')}}</a></p>
        <p>** {{aiTrans('Inviando questo modulo, accetto di ricevere tutto il materiale di marketing tramite e-mail, SMS e telefono.')}}</p>
        <p>*** {{aiTrans('Tutto il trading comporta dei rischi.')}}</p>
    </div>
</div>

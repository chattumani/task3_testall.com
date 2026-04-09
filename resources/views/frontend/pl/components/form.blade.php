<div class="hero-form">
    <h2>Utwórz konto</h2>
    <form class="main-form submitForm-api">
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="Imię" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="Nazwisko" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="E-mail" required>
        </div>
        <div class="form-group">
            <input  name="phone" class="uk-input phonejs" type="tel"
                placeholder="Telefon, np.  0100 123 4567" required>
         </div>
        <div class=" form-group">
            <input class="form-submit" value="DOWIEDZ SIĘ WIĘCEJ" type="submit">
        </div>
    </form>
    <div class="tnc_text">
        <p>*{{aiTrans(' Przesyłając, potwierdzasz, że przeczytałeś i zaakceptowałeś ')}}<a rel="nofollow"
                href="{{route('privacy',$country)}}" target="_blank"
                class="term-link">{{aiTrans('polityka prywatności')}}</a> i <a rel="nofollow" class="term-link"
                href="{{route('terms',$country)}}"
                target="_blank">{{aiTrans('warunki.')}}</a></p>
        <p>{{aiTrans('** Przesyłając ten formularz, wyrażam zgodę na otrzymywanie wszelkich materiałów marketingowych pocztą elektroniczną, SMS-em i telefonicznie.')}}</p>
        <p>{{aiTrans('*** Wszystkie transakcje niosą ze sobą ryzyko.')}}</p>
    </div>
</div>
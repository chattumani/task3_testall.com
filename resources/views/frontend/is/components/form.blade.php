<form class="uk-grid-small submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="first_name" type="text" placeholder="Fyrsta nafn" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="last_name" type="text" placeholder="Eftirnafn" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="email" type="email" placeholder="Tölvupóstur" required>
    </div>
    
    <div class="uk-width-1-1@s">
        <input class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
    </div>

    <div class=" uk-width-1-1@s">
        <input class="btn-submit" value="Örugg skráning" type="submit">
    </div>

</form>
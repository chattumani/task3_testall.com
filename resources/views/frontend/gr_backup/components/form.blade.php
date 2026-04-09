<form class="uk-grid-small submitForm-api" uk-grid>
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="first_name" type="text" placeholder="First Name" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="last_name" type="text" placeholder="Last Name" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input" name="email" type="email" placeholder="E-mail" required>
    </div>

    <div class="uk-width-1-1@s">
        <input class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
    </div>

    <div class=" uk-width-1-1@s">
        <input class="btn-submit" value="REGISTER NOW" type="submit">
    </div>

</form>

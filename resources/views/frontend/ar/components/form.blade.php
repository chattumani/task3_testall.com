<form class="hero-form main-form submitForm-api" method="POST">

    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="form-group">
        <input class="uk-input" type="text" name="first_name" placeholder="{{ aiTrans('الأسم الأول', $locale) }}"
            required>
    </div>
    <div class="form-group">
        <input class="uk-input" type="text" name="last_name" placeholder="{{ aiTrans('الأسم الأخير', $locale) }}"
            required>
    </div>
    <div class="form-group">
        <input class="uk-input" type="email" name="email" placeholder="{{ aiTrans('البريد الإلكتروني', $locale) }}"
            required>
    </div>
    {{-- <div class="form-group">
    <input class="uk-input" type="password" name="password" placeholder="{{aiTrans('Password',$locale)}}">
</div> --}}
    <div class="form-group">
        <input class="uk-input phonejs" name="phone" type="tel"
        placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
    </div>
    <div class=" form-group">
        <input class="form-submit" value="{{ aiTrans('المزيد', $locale) }}" type="submit">
    </div>
</form>

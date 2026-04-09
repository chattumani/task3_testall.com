<form data-id="form" class="submitForm-api">
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->
    <div class="alert alert-danger hidden" role="alert"></div>

    <div class="form-group">
        <input id="first_name" name="first_name" placeholder="Nombre" required>
        <div data-error-status="inactive" data-for-error="first_name">{{aiTrans('Tu nombre es demasiado corto (al menos 2 caracteres)')}}</div>

    </div>

    <div class="form-group">
        <input id="last_name" name="last_name" placeholder="Apellido" required>
        <div data-error-status="inactive" data-for-error="last_name">{{aiTrans('Tu apellido es demasiado corto (al menos 2 caracteres)')}}</div>

    </div>

    <div class="form-group">
        <input id="email" data-validate="email" name="email" placeholder="Email" required>
        <div data-error-status="inactive" data-for-error="email">{{aiTrans('Por favor, introduce tu verdadero correo electrónico')}} (<a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                data-cfemail="e0858a858d908c8fa0858d81898cce838f8d">[email&#160;protected]</a>)
        </div>

    </div>

    <div class="form-group">
            <input class="uk-input phonejs" name="phone" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
    </div>

    <div class="form-group">
        <button type="submit" class="main-form-btn">{{aiTrans('SABER MÁS')}}</button>
    </div>


</form>

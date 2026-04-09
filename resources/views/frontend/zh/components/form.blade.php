<div class="hero-form">
    <h2>创建账户</h2>
    <form class="main-form submitForm-api">
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="名字" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="姓" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="电子邮件" required>
        </div>
        <div class="form-group">
            <input name="phone" class="uk-input phonejs" type="tel"
                placeholder="{{ aiTrans(getPlaceholder($country), $locale) }}" required>
        </div>
        <div class=" form-group">
            <input class="form-submit" value="了解更多" type="submit">
        </div>
    </form>

</div>

<div class="hero-form">
    <h2>Hesap oluştur</h2>
    <form class="main-form submitForm-api">
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="İlk adi" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="Soy isim" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="E-posta" required>
        </div>
        <div class="form-group">
            <input name="phone" class="uk-input phonejs" type="tel"
                placeholder="{{ aiTrans(getPlaceholder($country), $locale) }}" required>
        </div>
        <div class=" form-group">
            <input class="form-submit" value="Daha fazla bilgi edin" type="submit">
        </div>
    </form>
    <div class="tnc_text">
        <p>* {{aiTrans("Göndererek, sözleşmesini okuyup kabul ettiğinizi onayliyorsunuz")}} <a rel="nofollow"
                href="{{ route('privacy', $country) }}" target="_blank" class="term-link">gizlilik politikasi</a> ve <a
                rel="nofollow" class="term-link" href="{{ route('terms', $country) }}" target="_blank">{{aiTrans("şartlar ve koşullar")}}.</a></p>
        <p>** {{aiTrans("Bu formu göndererek, tüm pazarlama materyallerini e-posta, SMS ve telefon yoluyla almayi kabul ediyorum.")}}
        </p>
        <p>*** {{aiTrans("Tüm İşlemler risk taşir")}}.</p>
    </div>
</div>

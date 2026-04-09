<div class="hero-form">
    <h2>계정을 생성하세요</h2>
    <form class="main-form submitForm-api">
        @csrf <!-- This is important for Laravel's CSRF protection -->
        <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
        <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

        <div class="form-group">
            <input class="uk-input" name="first_name" type="text" placeholder="이름" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="last_name" type="text" placeholder="성" required>
        </div>
        <div class="form-group">
            <input class="uk-input" name="email" type="email" placeholder="이메일" required>
        </div>
        <div class="form-group">
            <input  name="phone" class=" phonejs" type="tel" style="padding-left: 46px;"
            placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        </div>
        <div class=" form-group">
            <input class="form-submit" value="더 알아보기" type="submit">
        </div>
    </form>
    <div class="tnc_text">
        <p>{{aiTrans('* By submitting you confirm that you’ve read and accepted the privacy policy and terms of conditions.')}}</p>
        <p>{{aiTrans('** By submitting this form, I agree to receive all marketing material by email, SMS and telephone.')}}</p>
        <p>{{aiTrans('*** All Trading carries risk.')}}</p>
    </div>
</div>
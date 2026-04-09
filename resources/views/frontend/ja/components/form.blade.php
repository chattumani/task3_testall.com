<div class="hero-form">
    <div class="main-form-title">
        <h2>発見する <span>{{ $website_title }}</span></h2>
    </div>

    <div class="form_panel">
        <form class="uk-grid-small submitForm-api" uk-grid>
            @csrf <!-- This is important for Laravel's CSRF protection -->
            <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
            <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

            <div class="uk-width-1-1@s">
                <div class="form_group">
                    <input class="uk-input" name="first_name" type="text" placeholder="お名前" required>
                </div>
            </div>

            <div class="uk-width-1-1@s">
                <div class="form_group">
                    <input class="uk-input" name="last_name" type="text" placeholder="姓" required>
                </div>
            </div>
            <div class="uk-width-1-1@s">
                <div class="form_group">
                    <input class="uk-input" name="email" type="email" placeholder="電子メールs" required>
                </div>
            </div>

            <div class="uk-width-1-1@s">
                <div class="form_group">
                    <input  name="phone" class="uk-input phonejs" type="tel" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
                </div>
            </div>

            <div class=" uk-width-1-1@s">
                <div class="form_group">
                    <input value="もっと詳しく知る" id="form_btn" class="main-form-btn" type="submit">
                </div>
            </div>

            <div class="uk-width-1-1@s">
                <div class="form_checkbox">
                    <label for="checkboxAgree">
                        <input id="checkboxAgree" name="i_agree" type="checkbox" data-gtm-form-interact-field-id="0"
                            >
                            {{ aiTrans(
                                '私は、私の個人データ (氏名、電子メール アドレス、電話番号) をパートナーと共有することに同意します。 [website_title] 自分たちの目的のために。直接の提携パートナーは投資教育会社です。',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                        
                    </label>
                </div>
            </div>
        </form>
    </div>

</div>

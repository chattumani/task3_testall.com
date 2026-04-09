<form id="email-form" name="email-form" data-name="Email Form" class="members-form submitForm-api">
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="first-last-names-columns w-row">
        <div class="first-name-col w-col w-col-6">
            <div class="form-group">
                <input type="text" class="form-control w-input" maxlength="256" name="first_name"
                    data-name="FunnelRegistrationForm[first_name]" placeholder="Nama depan" required>
                <div class="warning-icon"></div>
            </div>
        </div>
        <div class="last-name-col w-col w-col-6">
            <div class="form-group">
                <input type="text" class="form-control w-input" maxlength="256" name="last_name"
                    data-name="FunnelRegistrationForm[last_name]" placeholder="Nama keluarga" required>
                <div class="warning-icon"></div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <input type="email" class="form-control w-input" maxlength="256" name="email"
            data-name="email" placeholder="Surel" required>
        <div class="warning-icon"></div>
    </div>
    <div class="form-group phone-rosw">
        <input  type="text" class="form-control w-input phonejs" maxlength="256"
            name="phone" data-name="FunnelRegistrationForm[phone_number]"
            placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
        <div class="warning-icon"></div>
    </div>
    <button type="submit" data-wait="Mohon tunggu..." class="button fullwidth w-button" >MULAI
        PERDAGANGAN</button>
    <div class="scenario-input w-embed"><input type="hidden" name="scenario" value="_user_registration_without_phone">
    </div>
    <div class="form-footer">{{aiTrans('Dengan mendaftar dan membuat akun, Anda menyatakan bahwa Anda
        telah membaca dan menyetujui Syarat dan
            Ketentuan dan Kebijakan
            Privasi dan Kebijakan Cookie.')}}<div
            class="members-form-policy-toggle">{{aiTrans('Baca selengkapnya')}}</div>
        <div class="members-form-policy-tooltip" style="display: none;">{{aiTrans('Dengan mendaftar dan
            membuat akun, Anda dengan ini mengonfirmasi dan mengakui bahwa kami bukanlah
            broker atau penasihat keuangan. Kami sendiri tidak mengoperasikan teknologi apa
            pun dan juga tidak memiliki kemampuan untuk mengirimkan sinyal apa pun.
            Informasi yang diberikan kepada Anda di sini adalah untuk tujuan informasi
            semata-mata dan bukan merupakan nasihat keuangan atau membebankan tanggung jawab
            apa pun pada pihak kami. Anda harus selalu melakukan riset pasar secara
            independen dan berkonsultasi dengan penasihat profesional sebelum mengambil
            keputusan investasi apa pun. Kami dapat mentransfer atau melepaskan data pribadi
            Anda untuk tujuan pemasaran atau bisnis kepada pihak ketiga yang mungkin
            mendapat imbalan dari kami, yang mungkin menggunakan data ini untuk menghubungi
            Anda atau untuk menjalankan operasi dan tujuan bisnis mereka sendiri dengan Anda
            secara langsung. Anda selanjutnya menyatakan bahwa Anda telah membaca dan
            menyetujui Syarat dan Ketentuan serta Kebijakan Privasi dan Kebijakan Cookie
            kami.')}}</div>
    </div>
</form>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const prefix = document.querySelector("#phone");

    window.intlTelInput(prefix, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>

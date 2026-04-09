<form id="email-form" name="email-form" data-name="Email Form" class="members-form submitForm-api" data-wf-page-id="62ea373cf69a703a125b8b63" data-wf-element-id="ba63cf81-cc01-7e0e-2709-c0815db86501">
    
    @csrf <!-- This is important for Laravel's CSRF protection -->
    <input type="hidden" class="country_code" name="country_code"> <!-- Hidden input to store the country code -->
    <input type="hidden" class="country_name" name="country_name"> <!-- Hidden input to store the country_name -->

    <div class="form-row">
        <div class="form-cell form-cell-fn">
            <div class="form-group">
                <input type="text" class="form-control w-input" maxlength="256" name="first_name" data-name="FunnelRegistrationForm[first_name]" placeholder="Primeiro nome" required>
                <div class="warning-icon"></div>
            </div>
        </div>
        <div class="form-cell form-cell-ln">
            <div class="form-group">
                <input type="text" class="form-control w-input" maxlength="256" name="last_name" data-name="FunnelRegistrationForm[last_name]" placeholder="Último nome" required>
                <div class="warning-icon"></div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <input type="email" class="form-control w-input" maxlength="256" name="email" data-name="FunnelRegistrationForm[email]" placeholder="E-mail" required>
        <div class="warning-icon"></div>
    </div>
    {{-- <div class="form-row-nowrap">
        <div class="form-cell">
            <div class="form-group">
                <input type="text" class="form-control w-input" maxlength="256" name="FunnelRegistrationForm[password]" data-name="FunnelRegistrationForm[password]" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{6,12}$" placeholder="Senha" required>
                <div class="warning-icon"></div>
            </div>
        </div>
        <div class="form-cell">
            <div class="button generate-pass">Gerar senhas</div>
        </div>
    </div> --}}
    {{-- <div class="form-group">
        <input type="text" class="form-control w-input" maxlength="256" name="FunnelRegistrationForm[country]" data-name="FunnelRegistrationForm[country]" placeholder="País" required>
        <div class="warning-icon"></div>
    </div> --}}
    <div class="phone-row">
        <div class="phone-cell">
            <div class="form-group">
                <input type="text" class="form-control w-input phonejs" maxlength="256" name="phone" data-name="FunnelRegistrationForm[phone_number]" placeholder="{{aiTrans(getPlaceholder($country),$locale)}}" required>
                <div class="warning-icon"></div>
            </div>
        </div>
    </div>
    <button type="submit" data-wait="Por favor, aguarde..." class="button fullwidth w-button" >{{aiTrans('INSCREVA-SE GRATUITAMENTE AGORA')}}</button>
    <div class="scenario-input w-embed"><input type="hidden" name="scenario" value="_user_registration_without_phone"></div>
    <div class="form-footer">{{aiTrans('Ao registrar-se e criar uma conta, você certifica que leu e concordou com nossos Termos e Condições e Política de Privacidade e Política de Cookies.')}}<div class="members-form-policy-toggle">{{aiTrans('Consulte Mais informação')}}</div>
        <div class="members-form-policy-tooltip" style="display: none;">{{aiTrans('Ao registrar-se e criar uma conta, você confirma e reconhece que não somos corretores nem consultores financeiros. Não operamos nenhuma tecnologia nem temos a capacidade de enviar sinais de qualquer tipo. As informações aqui apresentadas são apenas para fins informativos e não constituem aconselhamento financeiro nem impõem qualquer responsabilidade de nossa parte. Você sempre deve realizar pesquisas de mercado de forma independente e consultar um consultor profissional antes de tomar qualquer decisão de investimento. Poderemos transferir ou divulgar os seus dados privados para fins de marketing ou comerciais a terceiros pelos quais possamos ser remunerados, que poderão utilizar estes dados para contactá-lo ou para realizar as suas próprias operações e fins comerciais diretamente consigo. Você certifica ainda que leu e concordou com nossos Termos e Condições e Política de Privacidade e Política de Cookies.')}}</div>
    </div>
</form>

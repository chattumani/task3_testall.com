@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Condiciones de Uso del Sitio" }}</title>
    <meta name="description" content="{{ "Utiliza de manera segura y efectiva nuestros servicios mediante los términos y condiciones de $website_title, conoce tus obligaciones y derechos." }}" />
@endpush
@section('content')
    <div class="contact_page ready">
        <div class="container terms py-4">
            <h1 class="bold text-center">{{ aiTrans('CONDICIONES DE USO DEL SITIO WEB Y SERVICIOS') }}</h1>
            <h2 class="bold">{{ aiTrans('1. General') }}</h2>
            <div class="pl-3">
                <p>{{ aiTrans('1.1. Bienvenido a [website_title] (el "Sitio Web").', $locale, ['website_title' => $website_title]) }}</p>
                <p>{{ aiTrans('Para cualquier consulta, puede contactarnos a través de nuestro correo electrónico:') }} <a href="{{ route('home', $country) }}">{{ aiTrans('[website_title]', $locale, ['website_title' => $website_title]) }}</a>.</p>
                <p>{{ aiTrans('1.2. Este sitio web proporciona una visión general de plataformas de terceros (las "Plataformas de Terceros") que ofrecen contenido educativo sobre estrategias de inversión y análisis de mercados. [website_title] actúa como un intermediario, conectando a los usuarios con estas valiosas Plataformas de Terceros (los "Servicios").', $locale, ['website_title' => $website_title]) }}</p>
                <p>{{ aiTrans('1.3. Los términos de uso (los "Términos") aquí descritos rigen su interacción ("Usted", "Su" o "Usuario") con el Sitio Web y sus Servicios. Es esencial que revise estos Términos cuidadosamente antes de utilizar nuestros Servicios. Estos Términos constituyen un contrato vinculante entre Usted y el propietario del Sitio Web, Altrix Edge, en info[at][website_title]. Si no está de acuerdo con alguna parte de estos Términos, le recomendamos dejar de usar el Sitio Web inmediatamente. Al interactuar con el Sitio Web, acepta estos Términos, los cuales pueden ser modificados en el futuro.', $locale, ['website_title' => $website_title]) }}</p>
                <p>{{ aiTrans('Nuestra Política de Privacidad forma parte integral de estos Términos; su aceptación de estos Términos implica también la aceptación de nuestra Política de Privacidad, accesible') }} <a href="/es/privacy-policy">{{ aiTrans('aquí') }}</a>.</p>
            </div>
            <h2 class="bold">{{ aiTrans('2. Descripción de los Servicios') }}</h2>
            <div class="pl-3">
                <p>{{ aiTrans('2.1. Cabe destacar que no somos una plataforma de trading. Nuestro papel es facilitar su conexión con plataformas que ofrecen exclusivamente servicios educativos o de investigación de mercado.') }}</p>
                <p>{{ aiTrans('2.2. Facilitamos las conexiones entre usted y los proveedores de servicios que pueden ofrecer contenido educativo sobre técnicas de inversión y análisis de mercado, de acuerdo con sus intereses.') }}</p>
                <p>{{ aiTrans('2.3. Tras registrarse en nuestro sitio web con información precisa, un representante de un proveedor de servicios seleccionado se pondrá en contacto con usted para iniciar su recorrido educativo.') }}</p>
                <p>{{ aiTrans('2.4. Este representante le guiará a través de técnicas y estrategias de inversión, alineadas con sus intereses y las tendencias actuales del mercado, enriqueciendo su base de conocimientos en inversión.') }}</p>
            </div>
            <h2 class="bold">{{ aiTrans('3. Elegibilidad') }}</h2>
            <div class="pl-3">
                <p>{{ aiTrans('Para acceder al Sitio Web y utilizar los Servicios, debe cumplir con los siguientes criterios:') }}</p>
                <p>{{ aiTrans('3.1.1. Tener al menos 18 años;') }}</p>
                <p>{{ aiTrans('3.1.2. Poseer la autoridad y capacidad legal para aceptar y adherirse a estos Términos;') }}</p>
                <p>{{ aiTrans('3.1.3. No estar prohibido de usar el Sitio Web y/o los Servicios bajo las leyes de su residencia o del lugar desde el cual accede al Sitio Web.') }}</p>
            </div>
            <h2 class="bold">{{ aiTrans('4. Territorios Restringidos') }}</h2>
            <div class="pl-3">
                <p>{{ aiTrans('4.1. Nos reservamos el derecho de restringir el acceso al Sitio Web y/o a los Servicios en cualquier territorio donde el marco legal y regulatorio esté en conflicto con nuestros Servicios.') }}</p>
                <p>{{ aiTrans('4.2. Se pueden imponer criterios o condiciones adicionales a los usuarios de ciertos países para garantizar el cumplimiento de las leyes locales.') }}</p>
            </div>
            <h3 class="bold">{{ aiTrans('5. Actividades Prohibidas') }}</h3>
            <div class="pl-3">
                <p>{{ aiTrans('5.1. Los usuarios del Sitio Web y los Servicios no deben participar en ninguna de las siguientes actividades:') }}</p>
                <p>{{ aiTrans('5.1.1. Abusar del Sitio Web al cargar, descargar, distribuir o transmitir cualquier contenido que infrinja derechos, contenga virus, o sea ilegal o dañino.') }}</p>
                <p>{{ aiTrans('5.1.2. Modificar o eliminar cualquier aviso de derechos de autor u otras marcas propietarias en el Sitio Web.') }}</p>
                <p>{{ aiTrans('5.1.3. Acceder a los Servicios a través de una interfaz distinta a la proporcionada por el Sitio Web.') }}</p>
                <p>{{ aiTrans('5.1.4. Interferir o interrumpir el uso del Sitio Web o los Servicios por parte de otras personas.') }}</p>
                <p>{{ aiTrans('5.1.5. Utilizar sistemas automatizados, como bots, para acceder o utilizar el Sitio Web o los Servicios.') }}</p>
                <p>{{ aiTrans('5.1.6. Cargar o transmitir materiales no autorizados, incluyendo software espía o publicidad sin nuestra autorización expresa.') }}</p>
                <p>{{ aiTrans('5.1.7. Participar en actividades que simulan la apariencia o función de los Servicios sin autorización.') }}</p>
                <p>{{ aiTrans('5.1.8. Infringir leyes o regulaciones o promover actividades ilegales.') }}</p>
                <p>{{ aiTrans('5.1.9. Modificar, interrumpir o interferir con el código fuente del Sitio Web o descargar software dañino.') }}</p>
                <p>{{ aiTrans('5.1.10. Intentar descompilar cualquier tecnología incluida en el Sitio Web o utilizada para ofrecer los Servicios.') }}</p>
                <p>{{ aiTrans('5.2. Si no cumple con estos Términos, nos reservamos el derecho de restringir su acceso al Sitio Web y a los Servicios.') }}</p>
            </div>
            <h3 class="bold">{{ aiTrans('6. Derechos de Propiedad Intelectual') }}</h3>
            <div class="pl-3">
                <p>{{ aiTrans('6.1. Todo el contenido del Sitio Web, incluyendo textos, gráficos, logotipos y software, es propiedad de [website_title] o de sus licenciantes y está protegido por las leyes de propiedad intelectual.', $locale, ['website_title' => $website_title]) }}</p>
                <p>{{ aiTrans('6.2. [website_title] conserva todos los derechos sobre el Sitio Web y los Servicios. El uso del Sitio Web y los Servicios no otorga ningún derecho de propiedad o propiedad intelectual a los usuarios más allá del uso personal, no comercial.', $locale, ['website_title' => $website_title]) }}</p>
                <p>{{ aiTrans('6.3. Cualquier uso comercial o redistribución del contenido del Sitio Web, más allá de lo permitido por estos Términos, requiere nuestro consentimiento expreso por escrito.') }}</p>
            </div>
        </div>
    </div>
@endsection

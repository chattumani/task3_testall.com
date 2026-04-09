{{--
<div id="openModalLoading" class="modalDialog">
    <div>
        <div class="loading-spinner"></div>
    </div>
    <div class="loading-text">Connectez-vous avec l'entreprise...</div>
</div>

<input type="checkbox" checked id="dialog-modal-check" class="dialog-modal-check">
<section class="dialog">
    <div role="document" class="dialog-container">
        <div class="column-content">
            <div>
                <div class="dialog-header">
                    Descargo de responsabilidad:
                    <label for="dialog-modal-check" class="dialog-close-over">×</label>
                </div>
                <div class="dialog-content">

                    <div class="dialog-text-wrap">
                        <input type="checkbox" id="dialog-text-1">
                        <div class="dialog-text">
                            Echo Prism AI es una plataforma genérica utilizada con fines de marketing.

                            El sitio web y su operador no proporcionan ni ofrecen servicios o productos de comercio,
                            corretaje o inversión.

                            Al registrarte, te pondremos en contacto con un proveedor de servicios que podría
                            contactarte para ofrecerte información general, oportunidades de formación o estudios de
                            mercado sobre instrumentos financieros, materias primas, activos criptográficos, etc.

                            Este servicio podría implicar costos para ti. Por favor, revisa los Términos y
                            Condiciones, así como la información proporcionada en el sitio web del proveedor de
                            servicios.

                            El sitio web y su operador no verifican el estado regulatorio de sus clientes ni su
                            cumplimiento con todas las leyes y regulaciones pertinentes. El sitio web y su operador
                            no se hacen responsables de ninguna infracción de leyes y regulaciones o de cualquier
                            daño que puedas sufrir como resultado de tu interacción con el proveedor de servicios.

                            Ten en cuenta que cualquier inversión que consideres conlleva el riesgo de pérdida total
                            de tu capital.

                        </div>
                        <label for="dialog-text-1" class="dialog-text-more">Leer más</label>
                    </div>
                </div>
            </div>
            <div class="dialog-all-button-row">
                <label for="dialog-modal-check" class="risk-popup-btn">Entiendo</label>
            </div>
        </div>
    </div>
</section>
--}}
<footer class="footer">
    <div class="container">
        <div class="d-flex flex-column flex-md-row flex-wrap justify-content-between align-items-center">
            <a href="{{route('home',$country)}}" class="logo d-flex align-items-center">
                {{$website_title}}
            </a>
            <ul class="footer-menu">
                <li><a href="{{route('terms',$country)}}">{{aiTrans('Términos y Condiciones')}}</a></li>
                <li><a href="{{route('privacy',$country)}}">{{aiTrans('Política de Privacidad')}}</a></li>
            </ul>
        </div>
    </div>
</footer>



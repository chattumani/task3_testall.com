<div class="footer wf-section">
    <div class="container w-container">
        <div class="footer-copyright-and-navigation">
            <a href="{{ route('home', $country) }}" class="logo footer-logo w-inline-block">
                {{$website_title}}
            </a>
            <div class="copy-and-nav">
                <a href="{{ route('privacy', $country) }}" target="_blank" class="footer-link">{{aiTrans('Política de Privacidade')}}</a>
                <a href="{{ route('terms', $country) }}" target="_blank" class="footer-link">{{aiTrans('Termos e Condições')}}</a>
                <a href="{{ route('contact', $country) }}" class="footer-link">{{aiTrans('Contate-Nos')}}</a>
                <a href="{{ route('about', $country) }}" class="footer-link">{{aiTrans('Sobre nós')}}</a>
                <div class="footer-copyright">© do site 2025</div>
            </div>
        </div>
        
    </div>
</div>
<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=62ea373cf69a704d945b8b61"
    type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous">
</script>
<script src="{{ asset('frontend/assets/ar/dist') }}/js/immediate-edge-pro-redesign.js" type="text/javascript"></script>
<style>
    .w-nav-overlay {
        overflow: initial;
    }
</style>

<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
<script type="text/javascript">
    WebFont.load({
        google: {
            families: [
                "Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic",
                "Roboto:regular,700&display=swap"
            ]
        }
    });
</script>
<script async src="{{ asset('frontend/assets/pt/dist') }}/js/languageSwitcher.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.4.6/css/flag-icon.min.css" rel="stylesheet"
    media="print" onload="this.media='all'">
<script>
    document.addEventListener('geoInitialized', function(e) {
        $('.country-name').text(e.detail.country.name);
    });
    $('.year').html(new Date().getFullYear());

    // Countdown
    function startTimer(duration, display) {
        var timer = duration,
            minutes, seconds;
        setInterval(function() {
            minutes = parseInt(timer / 60, 10);
            seconds = parseInt(timer % 60, 10);

            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;

            display.text(minutes + ":" + seconds);

            if (--timer < 0) {
                timer = 0;
            }
        }, 1000);
    }

    (function($) {
        //Date
        let d = new Date();
        let month = d.getMonth() + 1;
        let day = d.getDate();
        let output = (day < 10 ? '0' : '') + day + '/' + (month < 10 ? '0' : '') + month + '/' + d.getFullYear();
        $('.today-date').html(output);

        let time = 60 * 6.4,
            display = $('.countdown');
        startTimer(time, display);
    })(jQuery);
</script>


<script>
    const faqItems = document.querySelectorAll('.faq-accordion-item');

    faqItems.forEach(item => {
        const title = item.querySelector('.faq-accordion-title');
        title.addEventListener('click', () => {
            const wrap = item.querySelector('.faq-accordion-wrap');
            const isActive = title.classList.contains('active');

            // Close all items
            document.querySelectorAll('.faq-accordion-title').forEach(title => title.classList.remove('active'));
            document.querySelectorAll('.faq-accordion-wrap').forEach(wrap => wrap.style.display = 'none');

            // Toggle current item
            if (!isActive) {
                title.classList.add('active');
                wrap.style.display = 'block';
            }
        });
    });
</script>
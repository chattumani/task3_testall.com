<div class="faq-arrow-active"></div>
<footer class="footer wf-section">
    <div class="container w-container">
        <div class="copy-and-nav">
            {{-- <a href="login.php" class="footer-link footer-link-last">Gabung</a> --}}
            <a href="{{ route('about', $country) }}" class="footer-link">{{aiTrans('Tentang kami')}}</a>
            <a href="{{ route('privacy', $country) }}" class="footer-link">{{aiTrans('Kebijakan pribadi')}}</a>
            {{-- <a href="cookie.php" class="footer-link">Kebijakan Cookie</a> --}}
            <a href="{{ route('terms', $country) }}" class="footer-link">{{aiTrans('Syarat dan ketentuan')}}</a>
            <a href="{{ route('contact', $country) }}" class="footer-link">{{aiTrans('Hubungi kami')}}</a>
            <div class="footer-copyright">© 2025</div>
        </div>
    </div>
    <div class="container w-container">
        <a href="{{ route('home', $country) }}" class="footer-logo-link w-nav-brand">
            <div class="logo">{{ $website_title }}</div>
        </a>
    </div>
    <div class="container w-container">

    </div>
</footer>
<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=630490c636fae08563c2eda7"
    type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
    crossorigin="anonymous"></script>
<script src="{{asset('frontend/assets/id/dist')}}/js/bitcoinrush2.js" type="text/javascript"></script>
<!-- [if lte IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/placeholders/3.0.2/placeholders.min.js"></script><![endif] -->
<style>
    .faq-accordion-title.active .faq-arrow {
        background-image: url("{{asset('frontend/assets/id/dist')}}/images/faq-item-close-item-icon.webp"), -webkit-gradient(linear, left top, left bottom, from(#6840d9), to(#9540d9));
        background-image: url("{{asset('frontend/assets/id/dist')}}/images/faq-item-close-item-icon.webp"), linear-gradient(180deg, #6840d9, #9540d9);
    }
</style>

<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
<script
    type="text/javascript">
    WebFont.load({
        google: {
            families: ["Ubuntu:400,700", "Roboto:100,100italic,300,300italic,regular,italic,500,500italic,700,700italic,900,900italic:cyrillic,cyrillic-ext,greek,greek-ext,latin&display=swap"]
        }
    });
</script>


<script async src="{{asset('frontend/assets/id/dist')}}/js/languageSwitcher.js"></script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.4.6/css/flag-icon.min.css" rel="stylesheet"
    media="print" onload="this.media='all'">
<script>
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
    const accordionItems = document.querySelectorAll('.faq-accordion-item');

    accordionItems.forEach(item => {
        const title = item.querySelector('.faq-accordion-title');
        title.addEventListener('click', () => {
            const wrap = item.querySelector('.faq-accordion-wrap');
            const isActive = title.classList.contains('active');

            // Close all accordion items
            document.querySelectorAll('.faq-accordion-title').forEach(title => title.classList.remove('active'));
            document.querySelectorAll('.faq-accordion-wrap').forEach(wrap => wrap.style.display = 'none');

            // If clicked item is not active, open it
            if (!isActive) {
                title.classList.add('active');
                wrap.style.display = 'block';
            }
        });
    });
</script>

<footer class="footer">
    <div class="container">
        <div class="d-flex flex-column flex-md-row flex-wrap justify-content-between align-items-center">
            <a href="{{route('home',$country)}}" dir="ltr" class="footer-logo">
                {{ $website_title }}
            </a>
            <ul class="footer-menu">
                <li>
                    <a href="{{route('terms',$country)}}">
                        {{aiTrans('용어')}}
                    </a>
                </li>
                <li>
                    <a href="{{route('privacy',$country)}}">{{aiTrans("개인정보처리방침")}}</a>
                </li>
                {{-- <li>
                    <a href="cookie-policy.php">
                        쿠키 정책
                    </a>
                </li> --}}
            </ul>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>

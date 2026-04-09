<div class="header__coutdown">
    <div class="header__coutdown-container uk-container">
        <div class="header-coutdown__text">
            <svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 512 512" role="graphics-symbol" aria-hidden="false" aria-label="">
                <path d="M256 512C114.6 512 0 397.4 0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256C512 397.4 397.4 512 256 512zM232 256C232 264 236 271.5 242.7 275.1L338.7 339.1C349.7 347.3 364.6 344.3 371.1 333.3C379.3 322.3 376.3 307.4 365.3 300L280 243.2V120C280 106.7 269.3 96 255.1 96C242.7 96 231.1 106.7 231.1 120L232 256z"></path>
            </svg>
           {{aiTrans('Warning: Due to extremely high media demand, we will close registration as of')}} {{date('d/m/Y')}} — <span id="headerCountdown">05:49</span>
        </div>
    </div>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            let startTime = 6 * 60 + 13;

            function startCountdown() {
                let timeRemaining = startTime;

                function updateCountdown() {
                    const minutes = Math.floor(timeRemaining / 60);
                    const seconds = timeRemaining % 60;
                    document.getElementById('headerCountdown').textContent =
                        `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

                    if (timeRemaining > 0) {
                        timeRemaining--;
                        setTimeout(updateCountdown, 1000);
                    }
                }

                updateCountdown();
            }

            startCountdown();
        });
    </script>
</div>
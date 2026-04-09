<script>
    const switcher = document.querySelector('.language-switcher');
    const switcherButton = document.querySelector('.language-switcher__selected a');

    switcherButton.addEventListener('click', (e) => {
        e.preventDefault();
        if (switcher.classList.contains('language-switcher__active')) {
            switcher.classList.remove("language-switcher__active")
        } else {
            switcher.classList.add("language-switcher__active")
        }
    });
</script>
<script>
    const modal = document.querySelector(".modal")
    const btn = document.querySelectorAll(".show-modal")

    btn.forEach(elem => {
        elem.onclick = (event) => {
            console.log(modal)
            event.preventDefault();
            modal.style.display = "block"
        }
    })
    window.onclick = function(event) {
        if (event.target === modal) {
            modal.style.display = "none"
        }
    }
    document.onkeydown = function(evt) {
        if (evt.key === "Escape" || evt.key === "Esc") {
            modal.style.display = "none"
        }
    };
</script>

<script src="{{asset('frontend/assets/en/dist/js/script1.js')}}"></script>

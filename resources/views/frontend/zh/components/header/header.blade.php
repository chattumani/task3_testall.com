<header class="header menu">
    <div class="container">
        <nav class="d-flex flex-wrap justify-content-between align-items-center flex-column flex-md-row py-4">
            <a href="{{route('home',$country)}}" class="logo d-flex align-items-center text-dark text-decoration-none mb-4 mb-md-0"
                dir="ltr">
                {{$website_title}}
            </a>
            <ul class="nav nav-pills d-flex align-items-center ">
                <li class="nav-item">
                    <a href="{{route('about',$country)}}" class="nav-link fs-5">
                        {{aiTrans('大約')}}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('contact',$country)}}" class="nav-link fs-5">
                        {{aiTrans("聯繫")}}
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a href="login.php" class="nav-link fs-5 border border-2 border-secondary">
                        登錄
                    </a>
                </li> --}}
            </ul>
        </nav>
    </div>
</header>

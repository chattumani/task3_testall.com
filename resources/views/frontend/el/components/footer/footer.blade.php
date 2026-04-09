<footer class="footer">
    <div class="container">
        <div class="d-flex flex-column flex-md-row flex-wrap justify-content-between align-items-center">
            <a href="{{route('home',$country)}}" class="logo">
                {{ $website_title }}
            </a>
            <ul class="footer-menu">
                <li><a href="{{route('terms',$country)}}">{{aiTrans('Όροι')}}</a></li>
                <li><a href="{{route('privacy',$country)}}">{{aiTrans('Απόρρητο')}}</a></li>
            </ul>
        </div>
    </div>
</footer>
<div id="openModalLoading" class="modalDialog">
    <div>
        <div class="loading-spinner"></div>
    </div>
    <div class="loading-text">{{aiTrans('Σας συνδέουμε με την εταιρεία...')}}</div>
</div> <input type="checkbox" checked id="dialog-modal-check" class="dialog-modal-check">
{{-- <div class="dialog">
    <div role="document" class="dialog-container">
        <div class="column-content">
            <div>
                <div class="dialog-header">
                    Αποποίηση ευθύνης:
                    <label for="dialog-modal-check" class="dialog-close-over">×</label>
                </div>
                <div class="dialog-content">

                    <div class="dialog-text-wrap">
                        <input type="checkbox" id="dialog-text-1">
                        <div class="dialog-text">
                            <div class="d-none d-lg-block">
                                <img src="{{asset('frontend/assets/gr/dist')}}/images/risk/popup/gr/risk-d.png" alt="">
                            </div>
                            <div class="d-none d-md-block d-lg-none">
                                <img src="{{asset('frontend/assets/gr/dist')}}/images/risk/popup/gr/risk-t.png" alt="">
                            </div>
                            <div class="d-md-none">
                                <img src="{{asset('frontend/assets/gr/dist')}}/images/risk/popup/gr/risk-m.png" alt="">
                            </div>
                        </div>
                        <label for="dialog-text-1" class="dialog-text-more">ΔΙΑΒΑΣΤΕ ΠΕΡΙΣΣΟΤΕΡΑ</label>
                    </div>
                </div>
            </div>
            <div class="dialog-all-button-row">
                <label for="dialog-modal-check" class="risk-popup-btn">Το κατανοώ</label>
            </div>
        </div>
    </div>
</div> --}}
<script type="text/javascript" src="{{asset('frontend/assets/el/dist')}}/js/main.js"></script>

@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | 질문이나 의견을 주려면 연락해 주세요" }}</title>
    <meta name="description" content="{{ "$website_title 팀은 여러분의 모든 질문에 응답하고, 암호화폐 거래를 효율적으로 만들기 위한 준비를 진행하고 있습니다. 늦지 않게 문의하십시오." }}" />
@endpush
@section('content')

<div class="container" style="max-width: 900px;">
    <h1 class="bold text-center big-font contact-us-header mb-4" style="margin-top: 0;">{{aiTrans('접촉')}}</h1>
    <form class="form form-body js-contact-form">
        <div class="credentials-inputs-container">
            <div class="input-wrapper">
                <i class="fas fa-user"></i>
                <input type="text" id="name" class="name" placeholder="이름" required="">
            </div>
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" class="email" placeholder="이메일" required="">
            </div>
        </div>
        <div class="input-wrapper">
            <textarea name="message" id="message" placeholder="메시지" cols="30" rows="10" required=""></textarea>
        </div>
        <div class="btn-wrapper">
            <button class="main-form-btn">{{aiTrans('메시지 보내기')}}</button>
        </div>
    </form>
</div>
</section>
    @push('css')
        <style>
            /* Custom CSS for the success message */
            .success-message {
                background-color: #d4edda;
                color: #155724;
                padding: 15px;
                border: 1px solid #c3e6cb;
                border-radius: 5px;
                margin-bottom: 20px;
            }

            /* Hide the message by default */
            .d-none {
                display: none;
            }

            /* Custom button styling */
            .btn-submit {
                background-color: #28a745; /* Custom green color */
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 18px;
            }

            .btn-submit:hover {
                background-color: #218838; /* Darker green on hover */
            }

            /* Basic form styling */
            .form-group input, .form-group textarea {
                width: 100%;
                padding: 10px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }

        </style>
    @endpush
    @push('js')
        <script>
            document.getElementById('contactForm').addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent traditional form submission

                // Simulate form submission
                setTimeout(function() {
                    // Show the success message
                    document.getElementById('successMessage').classList.remove('d-none');

                    // Optionally, clear the form fields
                    document.getElementById('contactForm').reset();
                }, 500); // Simulate server response delay
            });
        </script>
    @endpush
@endsection

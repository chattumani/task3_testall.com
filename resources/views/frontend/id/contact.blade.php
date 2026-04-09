@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Hubungi kami sekarang juga" }}</title>
    <meta name="description" content="{{ "Kami di $website_title siap membantu untuk semua pertanyaan terkait trading kripto Anda. Silahkan hubungi kami." }}" />
@endpush
@section('content')
<section class="contact-form-section w-clearfix wf-section">
    <div class="container w-container">
        <h1 class="contact-title">{{aiTrans('Hubungi kami')}}</h1>
        <div class="breadcrumbs">
            <ol>
                <li><a href="{{ route('home', $country) }}">{{ $website_title }}</a></li>
                <li>{{aiTrans('Hubungi kami')}}</li>
            </ol>
        </div>
    </div>
    <img loading="lazy" src="{{ asset('frontend/assets/id/dist') }}/images/contact-img.webp" sizes="(max-width: 991px) 100vw, (max-width: 1642px) 70vw, 1150px"  alt="{{ $website_title }} - {{aiTrans('Hubungi kami')}}" class="img-float-right contact-form-img">
    <div class="container contact-form-container w-container">
        <div class="blurred-bg contact-form-box">
            <img loading="lazy" src="{{ asset('frontend/assets/id/dist') }}/images/ctc-form-float_img.webp" alt="{{ $website_title }} - {{aiTrans('Hubungi kami')}}" class="ctc-form-float_img">
            <div class="contact-form-warp">
                <h2 class="contact-subtitle">{{aiTrans('Hubungi kami')}}</h2>
                <div class="w-form-wrapper">
                    <form data-name="" action="" method="post" id="email-form" name="email-form" class="contact-form" novalidate="novalidate">
                        <div class="form-group">
                            <input type="text" class="form-control control-bordered w-input" maxlength="256" name="FunnelContactForm[name]" data-name="FunnelContactForm[name]" placeholder="Masukkan nama">
                            <div class="warning-icon"></div>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control control-bordered w-input" maxlength="256" name="FunnelContactForm[email]" data-name="FunnelContactForm[email]" placeholder="Masukkan alamat email">
                            <div class="warning-icon"></div>
                        </div>
                        <div class="contact-cell">
                            <div class="form-group">
                                <textarea placeholder="Masukkan pesan..." maxlength="5000" data-name="FunnelContactForm[message]" name="FunnelContactForm[message]" id="field" class="form-control control-bordered textarea w-input"></textarea>
                                <div class="warning-icon"></div>
                            </div>
                        </div>
                        <div class="text-center"><button type="submit" data-wait="Please wait ..." class="button fullwidth old w-button">Mengirim pesan</button></div>
                    </form>
                    <div class="w-form-done">
                        <div>{{aiTrans('Thank you! Your submission has been received!')}}</div>
                    </div>
                    <div class="w-form-fail">
                        <div>{{aiTrans('Oops! Something went wrong while submitting the form.')}}</div>
                    </div>
                </div>
            </div>
        </div>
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

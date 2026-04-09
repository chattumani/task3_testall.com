@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title $website_name | Wir hören Ihnen gern zu" }}</title>
    <meta name="description" content="{{ "Unser Spezialist auf $website_title ist jederzeit verfügbar, um Ihre Fragen zu Kryptowährungen zu beantworten. Vertrauen Sie auf unseren Service!" }}" />
@endpush
@section('content')
<section class="uk-section">
    <div class="uk-container">

        <h1 class="title-2 uk-text-center">{{aiTrans('Kontaktieren Sie uns')}}</h1>
        <p class="descr uk-text-center">
            {{aiTrans("Ihre Zukunft im Krypto-Handel erwartet Sie. Registrieren Sie sich noch heute bei Paragonix Edge und lassen Sie uns sie gemeinsam gestalten.")}}
        </p>

        <div class="contact-form" uk-grid>
            <div class="uk-width-1-4@s"></div>
            <div class="uk-width-expand@s">
                <div class="cf-inner">
                    <form class="uk-grid-small" uk-grid>

                        <div class="uk-width-1-1@s">
                            <div class="form_group">
                                <input class="uk-input" type="text" placeholder="Geben Sie Ihren Vornamen ein">
                            </div>
                        </div>

                        <div class="uk-width-1-1@s">
                            <div class="form_group">
                                <input class="uk-input" type="email" placeholder="Geben Sie Ihre E-Mail-Adresse ein">
                            </div>
                        </div>

                        <div class="uk-width-1-1@s">
                            <textarea class="uk-textarea" type="textarea" placeholder="Geben Sie Ihre Nachricht ein"></textarea>
                        </div>

                        <div class=" uk-width-1-1@s">
                            <button class="sub-btn" type="submit">
                                <span class="button-text">Nachricht senden</span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
            <div class="uk-width-1-4@s"></div>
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

@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title - Prenez contact avec nous vite" }}</title>
    <meta name="description" content="{{ "Vous avez des questions ou besoin d'aide ? Connectez-vous à notre site $website_title, notre équipe sera là pour vous aider de manière expéditive." }}" />
@endpush

@section('content')
<section class="section1 py-5 contact_page" id="top">

    <div class="container" style="max-width: 900px;">
        <h1 class="bold text-center big-font contact-us-header" style="margin-top: 0;">{{aiTrans('Contact')}}</h1>
        <h2 class="form-header-p">{{aiTrans('Formulaire de contact')}}:</h2>
        <form class="form form-body js-contact-form">
            <div class="credentials-inputs-container">
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" id="name" class="name" placeholder="Nom" required="">
                </div>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" class="email" placeholder="E-mail" required="">
                </div>
            </div>
            <div class="input-wrapper">
                <textarea name="message" id="message" placeholder="Message" cols="30" rows="10" required=""></textarea>
            </div>
            <div class="btn-wrapper">
                <button class="main-form-btn">{{aiTrans('ENVOYER LE MESSAGE')}}</button>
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

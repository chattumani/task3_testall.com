@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Fale conosco sem atrasos" }}</title>
    <meta name="description" content="{{ "Não hesite em contactar a equipe de suporte do $website_title para esclarecimentos sobre negociação de criptomoedas." }}" />
@endpush
@section('content')
<div class="contact w-clearfix wf-section">
    <img loading="lazy" src="{{ asset('frontend/assets/pt/dist') }}/images/contact-img.webp" sizes="(max-width: 991px) 100vw, 50vw"  alt="{{ $website_title }} - Contate-Nos" class="img-float-right max-width-50-percent contact-image">
    <div class="container w-container">
        <h1>{{aiTrans('Contate-Nos')}}</h1>
        <div class="contact-form-warp">
            <div class="w-form-wrapper">
                <form data-name="" action="" method="post" id="email-form" name="email-form" class="contact-form" data-wf-page-id="62f100d8551494f3d8716116" data-wf-element-id="5b923abc-fcd6-8970-5604-5bab15c5eede" novalidate="novalidate">
                    <div class="contact-cell">
                        <div class="email-and-name w-row">
                            <div class="name-col w-col w-col-6">
                                <div class="form-group">
                                    <input type="text" class="form-control control-bordered w-input" maxlength="256" name="FunnelContactForm[name]" data-name="FunnelContactForm[name]" placeholder="Insira o nome">
                                    <div class="warning-icon"></div>
                                </div>
                            </div>
                            <div class="email-col w-col w-col-6">
                                <div class="form-group">
                                    <input type="email" class="form-control control-bordered w-input" maxlength="256" name="FunnelContactForm[email]" data-name="FunnelContactForm[email]" placeholder="Insira o endereço de e-mail">
                                    <div class="warning-icon"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="contact-cell">
                        <div class="form-group">
                            <textarea placeholder="Digite a mensagem..." maxlength="5000" data-name="FunnelContactForm[message]" name="FunnelContactForm[message]" id="field" class="form-control textarea w-input"></textarea>
                            <div class="warning-icon"></div>
                        </div>
                    </div>
                    <div class="text-center-2"><button type="submit" data-wait="Please wait ..." class="button w-button">Enviar mensagem</button></div>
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
    <div class="contact-bg-1"></div>
</div>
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

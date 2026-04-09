@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Contactați-ne acum pentru asistență" }}</title>
    <meta name="description" content="{{ "Echipa de la $website_title este pregătită să vă ofere consiliere și asistență la tranzacționarea criptocurrencies." }}" />
@endpush
@section('content')
    <section class="section2 sec3">
        <div class="uk-container">

            <div class="uk-text-center uk-margin-large-top uk-margin-large-bottom">
                <h1 class="f70">contact</h1>
            </div>

            <div class="contact-form" uk-grid>
                <div class="uk-width-1-3@s"></div>
                <div class="uk-width-1-3@s">
                    <div>
                        <form class="uk-grid-small uk-margin-large-bottom" uk-grid>

                            <div class="uk-width-1-1@s">
                                <div class="form_group">
                                    <input class="uk-input" type="text" placeholder="nume">
                                </div>
                            </div>

                            <div class="uk-width-1-1@s">
                                <div class="form_group">
                                    <input class="uk-input" type="email" placeholder="E-mail">
                                </div>
                            </div>

                            <div class="uk-width-1-1@s">
                                <textarea class="uk-textarea" rows="3" placeholder="Mesaj" aria-label="Textarea"></textarea>
                            </div>

                            <div class="uk-width-1-1@s">
                                <div class="form_group">
                                    <button id="form_btn" class="main-form-btn" type="submit">
                                        <span>
                                            <span class="button-text">{{aiTrans('Trimite Mesaj')}}</span>
                                            <span class="button-icon">
                                                <svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right"
                                                    viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z">
                                                    </path>
                                                </svg> </span>
                                        </span>
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
                <div class="uk-width-1-3@s"></div>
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
                background-color: #28a745;
                /* Custom green color */
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 18px;
            }

            .btn-submit:hover {
                background-color: #218838;
                /* Darker green on hover */
            }

            /* Basic form styling */
            .form-group input,
            .form-group textarea {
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

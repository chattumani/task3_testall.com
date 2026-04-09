@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Мы всегда готовы помочь вам" }}</title>
    <meta name="description" content="{{ "Ответы на ваши вопросы о торговле криптовалютами от команды $website_title всегда будут доступны. Смело обращайтесь к нам!" }}" />
@endpush
@section('content')
    <section class="p-5">
        <div class="container">
            <h1 class="display-4 fw-bold text-center mb-4">{{aiTrans('Контакт')}}</h1>

            <!-- Success message container -->
            <div id="successMessage" class="success-message d-none">
                {{aiTrans('Ваше письмо отправлено.')}}
            </div>

            <form id="contactForm" class="">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="{{aiTrans('Имя')}}" required>
                </div>
                <br>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="{{aiTrans('Электронная почта')}}" required>
                </div>
                <br>
                <div class="form-group">
                    <textarea cols="40" rows="10" class="form-control" placeholder="{{aiTrans('сообщение')}}" name="content" required></textarea>
                </div>
                <br>
                <button class="btn btn-primary btn-lg shadow-lg px-3 px-md-5 fs-4" type="submit">{{aiTrans('Отправить сообщение')}}</button>

            </form>
        </div>
    </section>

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
@endsection

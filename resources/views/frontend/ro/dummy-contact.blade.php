@extends('layouts.header_component.app')
@section('content')
<section class="py-7 " style="background: linear-gradient(90deg, #f26522, #f28e22); min-height: 300px;">
  <div class="container d-flex flex-column justify-content-center align-items-center text-center text-white" style="min-height: 300px;">
    <h1 class="fw-bold display-4 mb-3">{{ __('about.title', ['title' => config('app.website_title')]) }}</h1>
    <p class="lead mb-0">{{ __('about.subtitle') }}</p>
  </div>
</section>

<!-- Stylish Breadcrumb Section -->
<section class="py-3 bg-light border-top border-bottom">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
	  
	  @php
    $currentLocale = request()->route('country') ?? 'en';
@endphp

        <li class="breadcrumb-item">
   <a href="{{ '/' . $currentLocale . '/' }}" 
             class="text-decoration-none text-muted fw-semibold">
             {{ __('about.breadcrumb_home') }}
          </a>

		</li>
        <li class="breadcrumb-item active fw-bold" aria-current="page">{{ __('about.breadcrumb_connect') }}</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-6 mt-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-lg border-0">
          <div class="card-body p-5">
		  @if (session('success'))
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					{{ session('success') }}
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
		@endif
            <h3 class="mb-4 fw-semibold text-center"> {{ $formLabels['heading'] }}.</h3>
           <form action="{{ route('submit-form') }}" method="POST" class="submitForm-api">
    @csrf
    <input type="hidden" class="country_code" name="country_code">
    <input type="hidden" class="country_name" name="country_name">

    <div class="row g-3 my-5">
        <div class="col-md-6">
            <input name="first_name" type="text" class="form-control" placeholder="{{ $formLabels['first_name'] }}" required>
        </div>
        <div class="col-md-6">
            <input name="last_name" type="text" class="form-control" placeholder="{{ $formLabels['last_name'] }}" required>
        </div>
        <div class="col-12">
            <input name="email" type="email" class="form-control" placeholder="{{ $formLabels['email'] }}" required>
        </div>
        <div class="col-12">
            <input name="phone" type="tel" class="phonejs" placeholder="{{ $formLabels['phone'] }}" required>
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" checked disabled>
                <label class="form-check-label small text-muted">
                    {{ $formLabels['consent'] }}
                </label>
            </div>
        </div>
        <div class="col-12 text-center mt-3">
            <button type="submit" class="btn btn-lg px-5" style="background-color: #f26522; color: #fff; border-radius: 30px;">
                {{ $formLabels['submit'] }}
            </button>
        </div>
    </div>
</form>



          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection


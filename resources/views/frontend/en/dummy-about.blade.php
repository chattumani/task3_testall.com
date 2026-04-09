@extends('layouts.header_component.app')
@section('content')
<section class="py-7 " style="background: linear-gradient(90deg, #f26522, #f28e22); min-height: 300px;">
  <div class="container d-flex flex-column justify-content-center align-items-center text-center text-white" style="min-height: 300px;">
    <h1 class="fw-bold display-4 mb-3">About {{ config('app.website_title') }} </h1>
    <p class="lead mb-0">Empowering smarter trading decisions with AI innovation.</p>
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
			   Home
			</a>
			</li>
        <li class="breadcrumb-item active fw-bold" aria-current="page">About Us</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-6 mt-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h2 class="fw-bold mb-4 text-dark lh-base display-5 text-center">
          What does {{ config('app.website_title') }}  stand for?
        </h2>

        <p class="fs-5 text-muted mb-4">
          Cryptocurrencies have emerged as a formidable presence in the financial world, generating substantial wealth for early 
          investors. The rise of Bitcoin millionaires clearly illustrates this significant trend. Fortunately, there’s still an opportunity for you to participate and capture the profit potential that Bitcoin and other cryptocurrencies offer.
        </p>

        <p class="fs-5 text-muted mb-4">
          As these assets receive increasing recognition in the global financial landscape, their attractiveness is on the rise. 
          This upward trajectory indicates exceptional potential for their value. Thus, you have a unique chance to capitalize on this flourishing movement in international finance.
        </p>

        <p class="fs-5 text-muted mb-4">
          The greatest advantage of <strong>{{ config('app.website_title') }} </strong> is that it provides completely free access. This guarantees that users face no registration costs, 
          and there are no fees for deposits or withdrawals.
        </p>

        <p class="fs-5 text-muted">
          Moreover, there are no commissions or hidden charges to worry about. Additionally, our devoted customer support team is ready to help you with any questions or concerns you may have.
        </p>

        <!-- CTA -->
        <div class="text-center mt-5">
         @php
    $currentLocale = request()->route('country') ?? session('locale', 'en');
@endphp

<a href="{{ '/' . $currentLocale . '/' }}" 
   class="btn btn-lg px-5 py-3 rounded-pill text-white shadow" 
   style="background-color: #f26522;">
    🚀 <strong>Start Your Profitable Crypto Journey</strong>
</a>

        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-6 mt-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h2 class="fw-bold mb-4 text-dark lh-base display-5 text-center">
         The {{ config('app.website_title') }}  Team
        </h2>

        <p class="fs-5 text-muted mb-4">
          The creation of {{ config('app.website_title') }}  was born from a remarkable collaboration between skilled economists, technical experts, mathematicians, and market traders. Their joint commitment led to the development of an automated trading solution that consistently generates profits in the cryptocurrency space
		</p>

        <p class="fs-5 text-muted mb-4">
          With more than a century of combined experience, the {{ config('app.website_title') }}  team has crafted a platform that empowers traders of all levels to thrive in the trading landscape. Our main goal is to make cryptocurrency market opportunities accessible to everyone
		</p>

        <p class="fs-5 text-muted mb-4">
         To achieve this, we are currently providing a limited-time chance for free access to our innovative software. Take advantage of this incredible opportunity to achieve financial independence.
	   </p>
	
        <div class="text-center mt-5">
          <a href="{{ '/' . $currentLocale . '/' }}"  
   class="btn btn-lg px-5 py-3 rounded-pill text-white shadow" 
   style="background-color: #f26522;">
    🚀 <strong>JOIN US TODAY</strong>
</a>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection


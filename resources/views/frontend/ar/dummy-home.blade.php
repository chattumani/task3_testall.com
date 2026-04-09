@extends('layouts.header_component.app')
@extends('layouts.header_component.app')
@section('content')
 <!-- Hero Section -->
<section class="py-5" style="background-color: #f26522;">
  <div class="container">
    <div class="row align-items-center gx-5">

      <!-- Left Column: Heading + Image -->
      <div class="col-lg-6 text-white">
        <h1 class="fw-bold display-5 mb-3">
           {{ config('app.website_title') }}
        </h1>
        <p class="fs-5 lh-base">
          Revolutionize your trading with our cutting-edge AI-powered bot.
          Experience unparalleled performance and unlock consistent profits.
        </p>
      <img src="{{ asset('frontend/assets/fi/dist/images/img-3.png') }}"
		 alt="Najmira AI Trading Dashboard Preview"
		 class="img-fluid rounded mt-4 shadow-sm image-hover-effect"
		 style="border-radius: 18px;">

      </div>

      <!-- Right Column: Form -->
	 @include('layouts.header_component.localized-form')


    </div>
  </div>
</section>
<!-- Benefits -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="row align-items-center gy-5">
      
      <!-- Image Section -->
     <div class="col-lg-6">
	  <img src="{{ asset('frontend/assets/fi/dist/images/graph2.png') }}"
		   alt="Najmira AI Trading Performance Graph"
		   class="img-fluid rounded shadow hover-zoom"
		   style="border-radius: 20px;">
	</div>

      <!-- Text Content -->
      <div class="col-lg-6">
        <h2 class="fw-bold mb-4">
          Unlock the Future of Automated Trading with {{ config('app.website_title') }} 
        </h2>
        <p class="mb-3">
          Dive into the world of decentralized finance (DeFi) with {{ config('app.website_title') }} – your gateway to cryptocurrencies, blockchain tokens, and digital real estate.
        </p>
        <p class="mb-3">
          Since the 1970s, innovation has reshaped trading. Najmira continues this legacy, making markets more accessible and efficient.
        </p>
        <p class="mb-4">
          Our Tesler app, an AI-driven trading solution, empowers all levels of investors with precision, efficiency, and greater profitability.
		</p>
		  <div class="text-center mt-4">
		  <a href="#" class="btn btn-lg px-5 py-2 rounded-pill text-white shadow-sm border-0 join-btn">
			<strong>🚀 Join Our Community</strong>
		  </a>
		</div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-light" >
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Text Content -->
    <div class="col-lg-7 mb-4 mb-lg-0 d-flex flex-column justify-content-center">
  <h2 class="fw-bold mb-4 display-6">Unlocking the Power of Automated Trading</h2>

  <p class="mb-4">
    Online trading offers incredible potential, but navigating its complexities can be daunting. Protect your investments and
    maximize your returns with the security and sophistication of <strong>{{ config('app.website_title') }} </strong>.
  </p>

  <p class="mb-4">
    {{ config('app.website_title') }} empowers you to seamlessly enter the world of digital trading. All you need is a computer and internet
    connection to access a diverse range of assets like cryptocurrencies, CFDs, commodities, bonds, forex, and more.
  </p>

  <p class="mb-4">
    While online trading presents opportunities, it also carries inherent risks. Successful traders dedicate time and effort
    to mastering their strategies — especially beginners tempted by volatile assets.
  </p>

  <p class="">
    <strong>{{ config('app.website_title') }} </strong> is a revolutionary platform built to help novice and expert traders navigate the
    complexities of online trading with confidence and precision.
  </p>
</div>
 <!-- Right Image with Hover Effect -->
      <div class="col-lg-5 text-center">
        <img src="{{ asset('frontend/assets/fi/dist/images/graph4.png') }}"
             alt="Mobile AI Trading Interface Preview"
             class="img-fluid rounded hover-zoom"
             style="border-radius: 20px;">
      </div>

    </div>
  </div>
</section>
<section class="py-5 bg-white">
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Image with Hover Effect -->
      <div class="col-lg-6 mb-4 mb-lg-0 text-center">
        <img src="{{ asset('frontend/assets/fi/dist/images/graph3.png') }}" 
             alt="Smartphone Displaying Cryptocurrency Analytics" 
             class="img-fluid rounded shadow hover-zoom" 
             style="border-radius: 20px; transition: transform 0.3s ease-in-out;">
      </div>

      <!-- Right Text -->
      <div class="col-lg-6" style="font-size: 1.05rem; line-height: 1.8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        <h2 class="fw-bold mb-4">What is the Function of {{ config('app.website_title') }} ?</h2>
        <p class="mb-3">
          Join the revolution of decentralized finance (DeFi) and unlock the potential of diverse asset classes – cryptocurrencies,
          blockchain tokens, real estate, and more. Since its inception in the early 2010s, DeFi has attracted global users,
          from seasoned investors to newcomers, due to its lower transaction costs and unparalleled access to worldwide
          investment opportunities through {{ config('app.website_title') }} .
        </p>
        <p class="mb-3">
          Since the 1970s, groundbreaking innovations have reshaped the trading world, enabling the seamless digital exchange of
          various assets. Continuous advancements in trading platforms have made trading more accessible and efficient than ever before.
        </p>
        <p class="mb-4">
          Leveraging years of market expertise, we introduce the Tesler app, a powerful AI-powered trading solution designed exclusively
          for our members. This robust tool empowers traders of all levels, dramatically improving trading efficiency and profitability.
        </p>
		<div class="text-center mt-4">
		  <a href="#" class="btn btn-lg px-5 py-2 rounded-pill text-white shadow-sm border-0 join-btn">
			<strong>🚀 BECOME YOUR JOURNEY TODAY</strong>
		  </a>
		</div>
      </div>

    </div>
  </div>
</section>
<!-- How It Works -->
<section class="py-5 bg-white benefit-section">
  <div class="container">
    <!-- Section Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold">
        Benefits of Utilizing <span style="color: #f26522;">{{ config('app.website_title') }} </span>
      </h2>
      <div class="mx-auto " style="width: 80px; height: 4px; background-color: #f26522; margin-top: 10px;"></div>
      <p class="mt-3 text-muted lead ">
        Discover the perfect AI-powered trading solution designed to meet your specific needs with {{ config('app.website_title') }} .
        Unlock its powerful features and elevate your trading strategy. {{ config('app.website_title') }} is constantly evolving to
        provide you with the best possible trading experience.
      </p>
    </div>

    <!-- Benefit Items -->
    <div class="row g-4">

      <!-- Benefit 1 -->
      <div class="col-md-12 benefit-row d-flex flex-wrap align-items-center">
        <div class="col-md-4 text-center">
          <img src="{{ asset('frontend/assets/fi/dist/images/servimg1.png') }}" alt="Illustration Representing Effortless AI Setup Process" class="img-fluid benefit-icon" style="max-width: 200px;">
        
		</div>
        <div class="col-md-8 ps-md-4 mt-4 mt-md-0">
          <h4 class="fw-bold">Effortless Setup and Access</h4>
          <p class="benefit-text">
            Getting started with {{ config('app.website_title') }} is incredibly easy, accessible from anywhere. As a {{ config('app.website_title') }} user,
            you gain access to a powerful suite of features. Whether you're a seasoned trader or just beginning,
            our intuitive design guides you through setup seamlessly.
          </p>
          <p class="benefit-text">
            {{ config('app.website_title') }} has revolutionized trading accessibility for everyone. Developed with feedback from traders
            worldwide, our application ensures a smooth and enhanced trading experience for all users.
          </p>
        </div>
      </div>

      <!-- Benefit 2 -->
      <div class="col-md-12 benefit-row d-flex flex-wrap align-items-center">
        <div class="col-md-4 text-center">
          <img src="{{ asset('frontend/assets/fi/dist/images/servimg2.png') }}" alt="Maximize and Retain Trading Profits with AI" class="img-fluid benefit-icon" style="max-width: 200px;">
        
		</div>
        <div class="col-md-8 ps-md-4 mt-4 mt-md-0">
          <h4 class="fw-bold  ">Keep Your Profits, 100%</h4>
          <p class="benefit-text">
            Getting started with {{ config('app.website_title') }} is incredibly easy, accessible from anywhere. As a {{ config('app.website_title') }} user,
            you gain access to a powerful suite of features. Whether you're a seasoned trader or just beginning,
            our intuitive design guides you through setup seamlessly.
          </p>
          <p class="benefit-text">
            {{ config('app.website_title') }} has revolutionized trading accessibility for everyone. Developed with feedback from traders
            worldwide, our application ensures a smooth and enhanced trading experience for all users.
          </p>
        </div>
      </div>

      <!-- Benefit 3 -->
      <div class="col-md-12 benefit-row d-flex flex-wrap align-items-center">
        <div class="col-md-4 text-center">
          <img src="{{ asset('frontend/assets/fi/dist/images/servimg3.png') }}" alt="Transparent AI-Driven Trading Insights" class="img-fluid benefit-icon" style="max-width: 200px;">
        
		</div>
        <div class="col-md-8 ps-md-4 mt-4 mt-md-0">
          <h4 class="fw-bold">Complete Transparency, No Hidden Costs</h4>
          <p class="benefit-text">
            Getting started with {{ config('app.website_title') }} is incredibly easy, accessible from anywhere. As a {{ config('app.website_title') }} user,
            you gain access to a powerful suite of features. Whether you're a seasoned trader or just beginning,
            our intuitive design guides you through setup seamlessly.
          </p>
          <p class="benefit-text">
            {{ config('app.website_title') }} has revolutionized trading accessibility for everyone. Developed with feedback from traders
            worldwide, our application ensures a smooth and enhanced trading experience for all users.
          </p>
        </div>
      </div>

      <!-- Benefit 4 -->
      <div class="col-md-12 benefit-row d-flex flex-wrap align-items-center">
        <div class="col-md-4 text-center">
          <img src="{{ asset('frontend/assets/fi/dist/images/servimg4.png') }}" alt="Access AI Trading Tools from Anywhere" class="img-fluid benefit-icon" style="max-width: 200px;">
        </div>
        <div class="col-md-8 ps-md-4 mt-4 mt-md-0">
          <h4 class="fw-bold">Trade Anywhere, Anytime</h4>
          <p class="benefit-text">
            Getting started with {{ config('app.website_title') }} is incredibly easy, accessible from anywhere. As a {{ config('app.website_title') }} user,
            you gain access to a powerful suite of features. Whether you're a seasoned trader or just beginning,
            our intuitive design guides you through setup seamlessly.
          </p>
          <p class="benefit-text">
            {{ config('app.website_title') }} has revolutionized trading accessibility for everyone. Developed with feedback from traders
            worldwide, our application ensures a smooth and enhanced trading experience for all users.
          </p>
        </div>
      </div>

      <!-- Benefit 5 -->
      <div class="col-md-12 benefit-row d-flex flex-wrap align-items-center">
        <div class="col-md-4 text-center">
          <img src="{{ asset('frontend/assets/fi/dist/images/servimg5.png') }}" alt="Trade Anytime, Anywhere Strategy" class="img-fluid benefit-icon" style="max-width: 200px;">
        
		</div>
        <div class="col-md-8 ps-md-4 mt-4 mt-md-0">
          <h4 class="fw-bold">Customize Your Trading Strategy with {{ config('app.website_title') }} </h4>
          <p class="benefit-text">
            Getting started with {{ config('app.website_title') }} is incredibly easy, accessible from anywhere. As a {{ config('app.website_title') }} user,
            you gain access to a powerful suite of features. Whether you're a seasoned trader or just beginning,
            our intuitive design guides you through setup seamlessly.
          </p>
          <p class="benefit-text">
            {{ config('app.website_title') }} has revolutionized trading accessibility for everyone. Developed with feedback from traders
            worldwide, our application ensures a smooth and enhanced trading experience for all users.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <!-- Section Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold">
        Unlock Unprecedented Trading Success with 
        <span style="color: #f26522;">{{ config('app.website_title') }} !</span>
      </h2>
      <p class="text-muted fw-semibold" style="color: #f26522;">
        Follow these simple steps to get started.
      </p>
      <div class="mx-auto" style="width: 60px; height: 3px; background-color: #f26522;"></div>
    </div>

    <!-- Content Row -->
    <div class="row align-items-start gy-4 gy-lg-0">
      
      <!-- Left Image -->
      <div class="col-12 col-lg-6 text-center">
        <img src="{{ asset('frontend/assets/fi/dist/images/graph5.png') }}" 
             alt="Step-by-Step Trading" 
             class="img-fluid rounded shadow benefit-icon"
             style="border-radius: 12px; max-width: 100%; height: auto;">
      </div>

      <!-- Right Content -->
      <div class="col-12 col-lg-6 ps-lg-4">
        <!-- Step 1 -->
        <div class="step-item mb-4 d-flex">
          <div class="me-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 40px; height: 40px; background-color: #f26522; color: #fff; font-weight: bold;">
              1
            </div>
          </div>
          <div>
            <h5 class="fw-bold mb-2" style="color: #f26522;">SIGN UP</h5>
            <p class="mb-0">Begin your journey to financial freedom by registering on our platform...</p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="step-item mb-4 d-flex">
          <div class="me-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 40px; height: 40px; background-color: #f26522; color: #fff; font-weight: bold;">
              2
            </div>
          </div>
          <div>
            <h5 class="fw-bold mb-2" style="color: #f26522;">DEPOSIT FUNDS</h5>
            <p class="mb-0">
              Fund your account to start trading. While higher deposits can lead to greater potential profit, we understand
              that starting small is crucial. Begin with the minimum deposit and gradually increase your investment as you
              gain confidence and experience with {{ config('app.website_title') }} .
            </p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="step-item mb-4 d-flex">
          <div class="me-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 40px; height: 40px; background-color: #f26522; color: #fff; font-weight: bold;">
              3
            </div>
          </div>
          <div>
            <h5 class="fw-bold mb-2" style="color: #f26522;">START TRADING</h5>
            <p class="mb-1">
              Our user-friendly interface makes setting up and trading incredibly simple. Customize your trading settings
              to match your risk tolerance and preferences. With {{ config('app.website_title') }} ’s intuitive design, you can focus on
              achieving your financial goals.
            </p>
            <p class="mb-0">
              Once you're ready, click START and embark on your path to profitable trading!
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Button -->
    <div class="text-center mt-5">
      <a href="#" class="btn btn-lg px-5 py-2 rounded-pill text-white shadow-sm border-0" style="background-color: #f26522;">
        <strong>🚀 BEGIN YOUR JOURNEY NOW</strong>
      </a>
    </div>
  </div>
</section>


<section class="py-5 bg-light">
  <div class="container">
    <!-- Heading -->
    <div class="text-center mb-5">
      <h2 class="fw-bold display-6">
        Common Questions - <span style="color: #f26522;">{{ config('app.website_title') }} </span>
      </h2>
      <div class="mx-auto my-3" style="width: 60px; height: 4px; background-color: #f26522; border-radius: 5px;"></div>
      <p class="text-muted fs-5 px-md-5">
        Navigating the world of algorithmic trading can be daunting. At {{ config('app.website_title') }} , we’re committed to empowering you 
        with the knowledge and resources you need to succeed. Explore our frequently asked questions below to start mastering AI-powered trading.
      </p>
    </div>

    <!-- Accordion -->
    <div class="accordion accordion-flush" id="faqAccordion">

      <!-- Question 1 -->
      <div class="accordion-item border rounded mb-3 shadow-sm">
        <h2 class="accordion-header" id="headingOne">
          <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
            <i class="bi bi-lightbulb-fill text-warning me-2"></i>
            Is Prior Trading Experience Essential for Leveraging {{ config('app.website_title') }} ?
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            {{ config('app.website_title') }} is designed for everyone—from beginners to seasoned traders. No prior experience is needed! Our intuitive interface and educational resources make onboarding seamless, while powerful features ensure high performance.
          </div>
        </div>
      </div>

      <!-- Question 2 -->
      <div class="accordion-item border rounded mb-3 shadow-sm">
        <h2 class="accordion-header" id="headingTwo">
          <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            <i class="bi bi-bar-chart-fill text-primary me-2"></i>
            What types of trading assets are available through {{ config('app.website_title') }} ?
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            {{ config('app.website_title') }} offers a broad range of assets including cryptocurrencies, tokens, and forex. With access to top-tier markets, users enjoy a wide range of trading opportunities to suit all risk appetites.
          </div>
        </div>
      </div>

      <!-- Question 3 -->
      <div class="accordion-item border rounded mb-3 shadow-sm">
        <h2 class="accordion-header" id="headingThree">
          <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            <i class="bi bi-currency-dollar text-success me-2"></i>
            Is {{ config('app.website_title') }} costly to acquire?
          </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            {{ config('app.website_title') }} is affordable and accessible to all traders. Our flexible pricing ensures that even newcomers can start trading without major financial barriers—offering real value from the beginning.
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Text -->
    <div class="text-center mt-5 px-md-5">
      <p class="text-muted fs-5">
        Unlock your trading potential with {{ config('app.website_title') }} . Success in trading requires strategy and consistency—our platform empowers you with the right tools and guidance. Don't wait—take control of your financial future today!
      </p>
    </div>
  </div>
</section>


@endsection


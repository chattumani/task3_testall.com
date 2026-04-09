@extends('layouts.app')
@section('title', 'Terms and Conditions')

@section('content')
<section id="terms-and-conditions" class="py-5" style="background-color:#E4F3F7;">
  <div class="container">
 <h2 class="fw-bold text-center mb-5">
    {{ __('terms_conditions.heading') }}
</h2>

<div class="policy-section mb-5">
  <p>{!! __('terms_conditions.paragraph_1', ['brand' => config('app.brand_name')]) !!}</p>
  <p>{!! __('terms_conditions.paragraph_2', ['brand' => config('app.brand_name')]) !!}</p>
  <p>{!! __('terms_conditions.paragraph_3', ['brand' => config('app.brand_name')]) !!}</p>
</div>


<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">
    {{ __('no_investment_advice.heading') }}
  </h4>
  <p>{!! __('no_investment_advice.paragraph_1') !!}</p>
  <p>{!! __('no_investment_advice.paragraph_2') !!}</p>
  <p>{!! __('no_investment_advice.paragraph_3') !!}</p>
</div>


 <div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policies.products_and_services_heading') }}</h4>
  <p>{!! __('policies.products_and_services_p1') !!}</p>
  <p>{!! __('policies.products_and_services_p2') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policies.scope_and_modification_heading') }}</h4>
  <p>{!! __('policies.scope_and_modification_p1') !!}</p>
  <p>{!! __('policies.scope_and_modification_p2') !!}</p>
</div>


  <div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('requirements_policies.requirements_heading') }}</h4>
  <p>{!! __('requirements_policies.requirements_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('requirements_policies.proprietary_rights_heading') }}</h4>
  <p>{!! __('requirements_policies.proprietary_rights_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('requirements_policies.confidential_information_heading') }}</h4>
  <p>{!! __('requirements_policies.confidential_information_p1') !!}</p>
</div>


    <div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('liability_policies.prohibited_activities_heading') }}</h4>
  <p>{!! __('liability_policies.prohibited_activities_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('liability_policies.modifications_removals_heading') }}</h4>
  <p>{!! __('liability_policies.modifications_removals_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('liability_policies.disclaimer_heading') }}</h4>
  <p>{!! __('liability_policies.disclaimer_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('liability_policies.limitation_liability_heading') }}</h4>
  <p>{!! __('liability_policies.limitation_liability_p1') !!}</p>
</div>

	
		<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('legal_policies.indemnification_heading') }}</h4>
  <p>{!! __('legal_policies.indemnification_p1', ['brand' => config('app.brand_name')]) !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('legal_policies.third_party_heading') }}</h4>
  <p>{!! __('legal_policies.third_party_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('legal_policies.privacy_heading') }}</h4>
  <p>{!! __('legal_policies.privacy_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('legal_policies.legal_warning_heading') }}</h4>
  <p>{!! __('legal_policies.legal_warning_p1') !!}</p>
</div>

	
	 <div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('law_data_policies.choice_law_heading') }}</h4>
  <p>{!! __('law_data_policies.choice_law_p1') !!}</p>
</div>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('law_data_policies.data_protection_heading') }}</h4>
  <p>{!! __('law_data_policies.data_protection_p1') !!}</p>
  <p>{!! __('law_data_policies.data_protection_p2') !!}</p>
</div>


   
  </div>
</section>
@endsection

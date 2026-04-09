@extends('layouts.app')
@section('title', 'Privacy Policy')

@section('content')
<section id="privacy-policy" class="py-5" style="background-color:#E4F3F7;">
  <div class="container">
   <h2 class="fw-bold text-center mb-5">{{ __('policy.privacy_heading') }}</h2>

<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policy.privacy_commitment_title') }}</h4>
  <p>{{ __('policy.privacy_paragraph_1') }}</p>
  <p>{{ __('policy.privacy_paragraph_2') }}</p>
  <p>{{ __('policy.privacy_paragraph_3') }}</p>
</div>


    <!-- Grounds for Data Collection -->
  <!-- Grounds for Data Collection -->
<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policy.privacy_grounds_title') }}</h4>
  <p>{{ __('policy.privacy_grounds_p1') }}</p>
  <p>{{ __('policy.privacy_grounds_p2') }}</p>
</div>

<!-- How Do We Receive Data -->
<div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policy.privacy_receive_title') }}</h4>
  <p>{{ __('policy.privacy_receive_intro') }}</p>
  <ul>
    <li>{!! __('policy.privacy_receive_list1') !!}</li>
    <li>{!! __('policy.privacy_receive_list2') !!}</li>
    <li>{!! __('policy.privacy_receive_list3') !!}</li>
    <li>{!! __('policy.privacy_receive_list4') !!}</li>
  </ul>
</div>


    <!-- What Type of Data We Collect -->
    <div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policy.privacy_data_title') }}</h4>

  <h5 class="fw-bold mt-3">{{ __('policy.privacy_data_personal_title') }}</h5>
  <p>{{ __('policy.privacy_data_personal_p1') }}</p>
  <ul>
    <li>{!! __('policy.privacy_data_personal_list1') !!}</li>
    <li>{!! __('policy.privacy_data_personal_list2') !!}</li>
  </ul>

  <h5 class="fw-bold mt-4">{{ __('policy.privacy_data_nonpersonal_title') }}</h5>
  <ul>
    <li>{!! __('policy.privacy_data_nonpersonal_list1') !!}</li>
    <li>{!! __('policy.privacy_data_nonpersonal_list2') !!}</li>
  </ul>

  <p>{{ __('policy.privacy_data_final_p') }}</p>
</div>


    <!-- Tracking Technologies -->
   <div class="policy-section mb-5">
  <h4 class="fw-bold mb-3">{{ __('policy.privacy_tracking_title') }}</h4>
  <p>{{ __('policy.privacy_tracking_p1') }}</p>
  <p>{!! __('policy.privacy_tracking_p2') !!}</p>
</div>

	
	
 <div class="policy-section container">
  <h4 class="fw-bold mb-4">{{ __('policy.cookie_manage_title') }}</h4>

  <p>{{ __('policy.cookie_manage_p1') }}</p>
  <p>{{ __('policy.cookie_manage_p2') }}</p>
  <p>{{ __('policy.cookie_manage_p3') }}</p>

  <ul>
    <li><a href="https://support.google.com/chrome" target="_blank">{{ __('policy.cookie_link_chrome') }}</a></li>
    <li><a href="https://help.opera.com/en/mobile/" target="_blank">{{ __('policy.cookie_link_opera_mobile') }}</a></li>
    <li><a href="https://support.mozilla.org/en-US/products/firefox" target="_blank">{{ __('policy.cookie_link_firefox') }}</a></li>
    <li><a href="https://support.apple.com/safari" target="_blank">{{ __('policy.cookie_link_safari') }}</a></li>
    <li><a href="https://help.opera.com/en/latest/" target="_blank">{{ __('policy.cookie_link_opera') }}</a></li>
  </ul>

  <p>{{ __('policy.cookie_manage_p4') }}</p>

  <ul>
    <li>{{ __('policy.cookie_list_item1') }}</li>
    <li>{{ __('policy.cookie_list_item2') }}</li>
    <li>{{ __('policy.cookie_list_item3') }}</li>
    <li>{{ __('policy.cookie_list_item4') }}</li>
    <li>{{ __('policy.cookie_list_item5') }}</li>
    <li>{{ __('policy.cookie_list_item6') }}</li>
    <li>{{ __('policy.cookie_list_item7') }}</li>
  </ul>
</div>


 <div class="policy-section container">
 

     <h4 class="fw-bold mb-4">{{ __('policy.info_collect_title') }}</h4>
  <p>{{ __('policy.info_collect_p1') }}</p>
	<h5>{{ __('policy.info_use_title') }}</h5>
<ul>
  <li><strong>{{ __('policy.info_use_service_title') }}</strong> – {{ __('policy.info_use_service_text') }}</li>
  <li><strong>{{ __('policy.info_use_announcements_title') }}</strong> – {{ __('policy.info_use_announcements_text') }}</li>
  <li><strong>{{ __('policy.info_use_marketing_title') }}</strong> – {!! __('policy.info_use_marketing_text') !!}</li>
  <li><strong>{{ __('policy.info_use_optout_title') }}</strong> – {{ __('policy.info_use_optout_text') }}</li>
  <li><strong>{{ __('policy.info_use_analytics_title') }}</strong> – {{ __('policy.info_use_analytics_text') }}</li>
  <li><strong>{{ __('policy.info_use_protection_title') }}</strong> – {{ __('policy.info_use_protection_text') }}</li>
  <li><strong>{{ __('policy.info_use_enforcement_title') }}</strong> – {{ __('policy.info_use_enforcement_text') }}</li>
  <li><strong>{{ __('policy.info_use_compliance_title') }}</strong> – {{ __('policy.info_use_compliance_text') }}</li>
</ul>

<h5>{{ __('policy.data_sharing_title') }}</h5>

<ul>
  <li><strong>{{ __('policy.data_sharing_internal_title') }}</strong> – {{ __('policy.data_sharing_internal_text') }}</li>

  <li><strong>{{ __('policy.data_sharing_partners_title') }}</strong> – {{ __('policy.data_sharing_partners_text') }}</li>

  <li><strong>{{ __('policy.data_sharing_law_title') }}</strong> – {{ __('policy.data_sharing_law_text') }}</li>

  <li><strong>{{ __('policy.data_sharing_merger_title') }}</strong> – {{ __('policy.data_sharing_merger_text') }}</li>
</ul>

	<h5>{{ __('policy.data_transfer_title') }}</h5>
<p>{{ __('policy.data_transfer_text') }}</p>

<h5>{{ __('policy.data_protection_title') }}</h5>
<p>{{ __('policy.data_protection_text') }}</p>


    <!-- Retention -->
    <h5>{{ __('policy.retention_title') }}</h5>
<p>{{ __('policy.retention_text') }}</p>

<!-- EU User Rights -->
<h5>{{ __('policy.eu_user_rights_title') }}</h5>
<p>{{ __('policy.eu_user_rights_intro') }}</p>
<ul>
    <li>{{ __('policy.eu_user_rights_point_1') }}</li>
    <li>{{ __('policy.eu_user_rights_point_2') }}</li>
    <li>{{ __('policy.eu_user_rights_point_3') }}</li>
    <li>{{ __('policy.eu_user_rights_point_4') }}</li>
    <li>{{ __('policy.eu_user_rights_point_5') }}</li>
    <li>{{ __('policy.eu_user_rights_point_6') }}</li>
    <li>{{ __('policy.eu_user_rights_point_7') }}</li>
</ul>
    <p>{{ __('policy.eu_rights_note_text') }}</p>

<!-- How to Contact Us -->
<h5>{{ __('policy.contact_us_title') }}</h5>
<p>{{ __('policy.contact_us_text') }}</p>
<p><strong>{{ __('policy.contact_us_email') }}</strong></p>

<!-- Our Policy Toward Children -->
<h5>{{ __('policy.children_policy_title') }}</h5>
<p>{{ __('policy.children_policy_text') }}</p>


    <!-- Updates to This Policy -->
    <h5>{{ __('policy.updates_title') }}</h5>
<p>{{ __('policy.updates_text') }}</p>

 </div>
  </div>
</section>
@endsection

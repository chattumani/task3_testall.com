@php
  $lang = app()->getLocale();
@endphp

<section id="mudrovaxis-advanced" class="theme-fr mudrovaxis-advanced-fr">
  <div class="container">

    <div class="row g-5 align-items-center {{ $lang == 'fr' ? 'flex-row-reverse' : '' }}">

      <!-- LEFT : CONTENT -->
      <div class="col-lg-6 mudrovaxis-adv-content-fr">

        <h2 class="mudrovaxis-adv-title-fr">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-adv-text-fr">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="mudrovaxis-adv-text-fr">
          {!! __('comprehend.para2') !!}
        </p>

        <!-- FEATURES -->
        <div class="row g-4 mt-4">

          @php
            $items = [
              ['icon' => 'bi-database', 'title' => 'analysis.data_heading', 'text' => 'analysis.data_text'],
              ['icon' => 'bi-bar-chart-line', 'title' => 'analysis.market_heading', 'text' => 'analysis.market_text'],
              ['icon' => 'bi-lightbulb', 'title' => 'strategy.strategy_heading', 'text' => 'strategy.strategy_text'],
              ['icon' => 'bi-lightning-charge', 'title' => 'strategy.execution_heading', 'text' => 'strategy.execution_text'],
            ];
          @endphp

          @foreach($items as $item)
          <div class="col-sm-6">
            <div class="mudrovaxis-adv-card-fr">

              <div class="mudrovaxis-adv-card-inner-fr">
                <div class="mudrovaxis-adv-icon-fr">
                  <i class="bi {{ $item['icon'] }}"></i>
                </div>

                <div>
                  <h6 class="mudrovaxis-adv-card-title-fr">
                    {{ __($item['title']) }}
                  </h6>
                  <p class="mudrovaxis-adv-card-text-fr">
                    {{ __($item['text']) }}
                  </p>
                </div>
              </div>

            </div>
          </div>
          @endforeach

        </div>
      </div>

      <!-- RIGHT : IMAGE -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/mudra_rightfr.jpg') }}"
             class="mudrovaxis-adv-img-fr img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

    </div>
  </div>
</section>
<hr/>
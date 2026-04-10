<div class="col-md-3">
    <div class="card {{ $cardBg }}">
        <div class="card-statistic-3 p-4">
            <div class="card-icon card-icon-large">
                <i class="fas {{ $icon }}"></i>
            </div>
            <div class="mb-4">
                <h5 class="card-title mb-0">{{ $title }}</h5>
            </div>
            <div class="row align-items-center mb-2 d-flex">
                <div class="col-8">
                    <h2 class="d-flex align-items-center mb-0">
                        {{ $currency ?? '' }}{{  $value ? number_format($value,2) : 0 }}
                    </h2>
                </div>
                
            </div>
            
        </div>
    </div>
</div>

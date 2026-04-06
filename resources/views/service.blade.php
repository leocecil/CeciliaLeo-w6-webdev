@extends('base.base')
@section('content')
    <div class="container">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
                <p class="lead text-muted">Choose the perfect photobooth package for your special moment</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                
                @foreach ($packages as $package)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 {{ $package['card_border'] }} shadow-sm transition-transform">
                        
                        <div class="card-header {{ $package['header_bg'] }} text-center py-3 position-relative">
                            @if ($package['is_popular'])
                                <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-dark text-warning border border-warning px-3 py-2 shadow-sm">Most Popular</span>
                                <h4 class="my-0 fw-bold mt-2">{{ $package['name'] }}</h4>
                            @else
                                <h4 class="my-0 fw-normal">{{ $package['name'] }}</h4>
                            @endif
                        </div>

                        <div class="card-body bg-white text-center d-flex flex-column">
                            <h1 class="card-title pricing-card-title h3">{{ $package['price'] }}<small class="text-muted fw-light">{{ $package['duration'] }}</small></h1>
                            
                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                @foreach ($package['features'] as $feature)
                                    <li class="py-2 {{ !$loop->last ? 'border-bottom' : '' }} {{ $package['is_popular'] ? 'text-dark fw-medium' : 'text-muted' }}">
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>

                            <button type="button" class="w-100 btn btn-lg {{ $package['btn_class'] }} mt-auto">
                                Choose {{ explode(' ', $package['name'])[1] ?? 'Package' }}
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            
        </div>
@endsection
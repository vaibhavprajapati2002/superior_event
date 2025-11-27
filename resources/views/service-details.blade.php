@extends('index-main')

@section('csscontent')
    <style>
        #header-1 {
            display: none;
        }

        @media only screen and (min-width: 990px) {
            #breadcrumb-section {
                margin-top: 130px;
            }
        }

        .service-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
@endsection

@section('content')

    <!-- breadcrumb -->
    <section id="breadcrumb-section" class="breadcrumb-section clearfix">
        <div class="jarallax" style="background-image: url('{{ asset('assets/images/breadcrumb/event11.jpg') }}');">
            <div class="overlay-black">
                <div class="container text-center">
                    <div class="breadcrumb-title mb-3">
                        <span class="sub-title">Service Details</span>
                        <h2 class="big-title">{{ $service->name ?? 'Service Details' }}</h2>
                    </div>
                    <ul class="breadcrumb-list">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li class="active">{{ $service->name ?? '' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- service details -->
    <section id="service-details-section" class="sec-ptb-100 clearfix">
        <div class="container">
            <div class="row">

                <!-- main content -->
                <div class="col-lg-8 col-md-12">
                    @if (isset($service))
                        <div class="service-details mb-5">
                            <!-- Service Title -->
                            <h2 class="mb-3">{{ $service->name }}</h2>

                            <!-- Service Image -->
                            @if ($service->image1)
                                <img src="{{ asset('ServiceImages/' . $service->image1) }}" alt="{{ $service->name }}"
                                    class="service-image mb-4">
                            @endif

                            <!-- Service Description -->
                            <p class="black-color mb-4">
                                {!! $service->description ?? 'No description available.' !!}
                            </p>

                            @if (!empty($service->extra_info))
                                <h4>More About This Service</h4>
                                <p>{!! $service->extra_info !!}</p>
                            @endif
                        </div>
                    @else
                        <p>Service not found.</p>
                    @endif
                </div>

                <!-- sidebar -->
                <div class="col-lg-4 col-md-12">
                    <div class="sidebar-section">

                        <!-- Recent Services -->
                        <div class="recent-post-wrapper mb-4">
                            <h3 class="mb-3">Recent Services</h3>
                            @if (isset($recent_services) && $recent_services->count() > 0)
                                @foreach ($recent_services as $recent)
                                    <div class="recent-item mb-3 d-flex align-items-center">
                                        <img src="{{ asset('ServiceImages/' . $recent->image1) }}" alt="{{ $recent->name }}"
                                            width="70" height="70"
                                            style="object-fit:cover; border-radius:5px; margin-right:10px;">
                                        <a href="{{ route('service-details', $recent->id) }}">{{ $recent->name }}</a>
                                    </div>
                                @endforeach
                            @else
                                <p>No recent services available.</p>
                            @endif
                        </div>

                        <!-- Contact CTA -->
                        <div class="contact-cta text-center p-4" style="background:#7b360A; border-radius:10px;">
                            <h4 class="text-white mb-2">Need Help?</h4>
                            <p class="text-white mb-3">Contact us to plan your perfect event experience.</p>
                            <a href="{{ url('/contact') }}" class="custom-btn">Contact Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('jscontent')
@endsection

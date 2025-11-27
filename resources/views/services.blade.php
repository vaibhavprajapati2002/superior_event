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

        /* Service Card Styling */
        .service-card {
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card img {
            height: 220px;
            width: 100%;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }

        .service-card-body {
            background: #fff;
            text-align: center;
            padding: 15px;
        }

        .service-card-body h5 {
            font-weight: 700;
            color: #7b360A;
        }

        .service-card-body p {
            font-size: 14px;
            color: #555;
            height: 60px;
            overflow: hidden;
        }

        /* Hover Button */
        .hover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-card:hover .hover-overlay {
            opacity: 1;
        }

        .view-details-btn {
            background-color: #7b360A;
            color: #fff;
            padding: 10px 20px;
            border-radius: 25px;
            text-transform: uppercase;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .view-details-btn:hover {
            background-color: #5e2a07;
            text-decoration: none;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <!-- breadcrumb-section -->
    <section id="breadcrumb-section" class="breadcrumb-section clearfix">
        <div class="jarallax" style="background-image: url(assets/images/breadcrumb/events14.jpg);">
            <div class="overlay-black">
                <div class="container text-center">
                    <div class="breadcrumb-title mb-4">
                        <h2 class="big-title">superior <strong style="text-transform: uppercase;">services</strong></h2>
                        <span class="sub-title"> “We don’t just plan events — we create unforgettable experiences.”</span>
                    </div>
                    <ul class="breadcrumb-list list-inline">
                        <li class="list-inline-item"><a href="/" class="breadcrumb-link">Home</a></li>
                        <li class="list-inline-item active" aria-current="page">Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- service-section -->
    <section id="service-section" class="service-section sec-ptb-100 clearfix">
        <div class="container">
            <div class="row">

                <!-- Left Side: Services -->
                <div class="col-lg-8">
                    <div class="row">
                        @foreach ($data as $service)
                            <div class="col-md-4 mb-4">
                                <div class="card service-card">
                                    <img src="{{ asset('ServiceImages/' . $service->image1) }}" alt="{{ $service->name }}">

                                    <div class="hover-overlay">
                                        <a href="{{ route('service-details', $service->id) }}" class="custom-btn">View
                                            Details</a>
                                    </div>

                                    <div class="service-card-body">
                                        <h5>{{ $service->name }}</h5>
                                        <p>{{ Str::limit(strip_tags($service->description), 80, '...') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Side: Service Categories -->
                <div class="col-lg-4">
                    <div class="service-content ps-lg-5">
                        <div class="service-type-list mb-50">
                            <ul class="list-unstyled">
                                @foreach ([
                                    'Theme Wedding', 'Anchoring', 'Mahila Sangeet', 'Varmala Entry', 'Haldi', 'Mehandi',
                                    'Mamera', 'Musical Free and Events', 'Bhajan Sandhya', 'Faag Mahotsav',
                                    'Parichay Sammelan', 'Raas Garba', 'Dance Group-Western', 'Folk Dance',
                                    'Stage Shows', 'Star Night', 'Laughter and Fashion Shows',
                                    'Academic Social Corporate Show'
                                ] as $item)
                                    <li class="mb-2">
                                        <span class="icon mt-2" style="color: #7b360a"><i
                                                class="fas fa-arrow-circle-right"></i></span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('jscontent')
    <script>
        $(document).ready(function() {
            $('#service').addClass("active");
        });
    </script>
@endsection

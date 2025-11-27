@extends('index-main')
@section('csscontent')
    <style>
        #header-2 {
            display: none;
        }
    </style>
    <style>
        .video-section {
            position: relative;
            width: 100%;
            height: 100vh;
            /* Full viewport height */
            overflow: hidden;
        }

        .background-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Ensures the video covers the whole area */
            z-index: 0;
        }

        .overlay-black {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            /* Semi-transparent overlay */
        }

        .content {
            position: relative;
            z-index: 2;
        }

        .custom-btn,
        .start-btn {
            display: inline-block;
            padding: 10px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .custom-btn {
            background-color: #fff;
            color: #000;
        }

        .custom-btn:hover {
            background-color: #f5a623;
            color: #fff;
        }

        .start-btn {
            background-color: #f5a623;
            color: #fff;
        }

        .start-btn:hover {
            background-color: #fff;
            color: #000;
        }
    </style>
    <style>
        .map-section {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
        }

        /* The Google Map as the background */
        .map-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            z-index: 0;
        }

        /* Overlay content area */
        .address-wrapper {
            position: relative;
            z-index: 2;
            background: rgba(0, 0, 0, 0.5);
            /* semi-transparent overlay for readability */
            color: #fff;
            padding: 30px;
        }



        .custom-btn {
            background-color: #7b360A;
            color: #fff;
            padding: 12px 30px;
            border-radius: 30px;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }

        .custom-btn:hover {
            background-color: #5e2a07;
            color: #fff;
            text-decoration: none;

        }
    </style>
    <style>
        /* Gallery section styling */
        .event-gallery-section {
            padding: 80px 0;
        }

        /* Image container */
        .gallery-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            height: 300px;
            /* fixed height for uniform grid */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Image fit styling */
        .gallery-card img.gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease, filter 0.4s ease;
        }

        /* Hover effect */
        .gallery-card:hover img.gallery-img {
            transform: scale(1.08);
            filter: brightness(0.9);
        }

        /* Custom button */
        .custom-btn {
            display: inline-block;
            background-color: #7b360A;
            color: #fff;
            padding: 10px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .custom-btn:hover {
            background-color: #a45a1d;
            color: #fff;
        }
    </style>
@endsection
@section('content')
    <section class="video-section position-relative">
        <!-- Background Video -->
        <video autoplay muted loop playsinline class="background-video" style="opacity: 0.9;">
            <source src="{{ asset('assets/real/superiorvideo.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>


        </div>
    </section>

    <!-- video-section - end  -->

    <!-- about-section - start
                                                                                                               0 ================================================== -->
    <section id="about-section" style="border: 2px solid #000;" class="about-section sec-ptb-100 clearfix">
        <div class="container">
            <div class="row">

                <!-- section-title - start -->
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="section-title text-left">
                        <span class="line-style"></span>
                        <small class="sub-title">we are superior events</small>
                        <h2 class="big-title" style="color:#7b360A;"><strong>No.1</strong> Events Management</h2>
                        <p class="black-color mb-50">
                            Renowned for excellence & humble planning, our firm stands as the pinnacle of event management.
                            With unparalleled
                            expertise, dedication, understanding, we orchestrate unforgettable experiences, setting the
                            standard for
                            industry innovation and client satisfaction.
                        </p>
                        <a href="{{ route('about') }}" class="custom-btn">
                            about superior events
                        </a>
                    </div>
                </div>
                <!-- section-title - end -->

                <!-- about-item-wrapper - start -->
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="about-item-wrapper ul-li">
                        <ul>

                            <li>
                                <a href="#!" class="about-item">
                                    <span class="icon">
                                        <i class="flaticon-handshake"></i>
                                    </span>
                                    <strong class="title">
                                        Friendly Team
                                    </strong>
                                    <small class="sub-title">
                                        Our friendly and dedicated team of 10+ professionals
                                    </small>
                                </a>
                            </li>
                            <li>
                                <a href="#!" class="about-item">
                                    <span class="icon">
                                        <i class="flaticon-handshake"></i>
                                    </span>
                                    <strong class="title">
                                        Anchoring
                                    </strong>
                                    <small class="sub-title">
                                        Engaging and professional anchoring that elevates every moment of your event
                                    </small>
                                </a>
                            </li>

                            <li>
                                <a href="#!" class="about-item">
                                    <span class="icon">
                                        <i class="flaticon-handshake"></i>
                                    </span>
                                    <strong class="title">
                                        Customized Solution
                                    </strong>
                                    <small class="sub-title">
                                     provide tailor-made rubber and industrial solutions designed to meet.
                                    </small>
                                </a>
                            </li>
                            <li>
                                <a href="#!" class="about-item">
                                    <span class="icon">
                                        <i class="flaticon-two-balloons"></i>
                                    </span>
                                    <strong class="title">
                                        perfect venues
                                    </strong>
                                    <small class="sub-title">
                                        Discover the perfect venues
                                    </small>
                                </a>
                            </li>

                            <li>
                                <a href="#!" class="about-item">
                                    <span class="icon">
                                        <i class="flaticon-light-bulb"></i>
                                    </span>
                                    <strong class="title">
                                        Innovative Ideas
                                    </strong>
                                    <small class="sub-title">
                                        Explore brilliant ideas; we have millions to offer
                                    </small>
                                </a>
                            </li>
                            <li>
                                <a href="#!" class="about-item">
                                    <span class="icon">
                                        <i class="flaticon-light-bulb"></i>
                                    </span>
                                    <strong class="title">
                                        Skilled Professionals
                                    </strong>
                                    <small class="sub-title">
                                        Tailored events crafted by seasoned professionals
                                    </small>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
                <!-- about-item-wrapper - end -->

            </div>
        </div>
    </section>

    <section id="event-gallery-section" class="event-gallery-section sec-ptb-100 clearfix" style="border: 2px solid #000;">
        <div class="container">
            <!-- section-title -->
            <div class="section-title text-center mb-50">
                <h2 class="big-title" style="color:#7b360A;">Your Story <strong>Our Creativity</strong></h2>
                <small class="sub-title">The Superior Gallery</small>
            </div>

            <!-- gallery grid -->
            <div class="row">
                @foreach ($item as $gallery)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="gallery-card">
                            <a class="popup-link" href="{{ asset('GalleryImages/' . $gallery->image) }}">
                                <img src="{{ asset('GalleryImages/' . $gallery->image) }}" alt="Gallery Image"
                                    class="img-fluid gallery-img">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- explore more button -->
            <div class="text-center mt-4">
                <a href="/gallery" class="custom-btn">Explore More Photos</a>
            </div>
        </div>
    </section>

    <section id="event-expertise-section" style="border: 2px solid #000;"
        class="event-expertise-section bg-gray-light sec-ptb-100 clearfix">
        <div class="container">

            <!-- section-title - start -->
            <div class="section-title text-center mb-50">
                <small class="sub-title">our services</small>
                <h2 class="big-title" style="color:#7b360A;">superior Events <strong>Expertise</strong></h2>
            </div>
            <!-- section-title - end -->

            {{-- <div class="row">
                @foreach ($services as $service)
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <img src="{{ asset('ServiceImages/' . $service->image1) }}" alt="">
                            </div>
                            <div class="card-footer">
                                <h3>{{ $service->name }}</h3>
                                <span>{{ $service->starting_price }}</span>
                            </div>
                        </div>
                        <br>
                    </div>
                @endforeach

            </div> --}}
            <div class="row align-items-stretch">
                @foreach ($services as $service)
                    <div class="col-lg-4 d-flex">
                        <div class="card flex-fill mt-4">
                            <div class="card-body">
                                <img src="{{ asset('ServiceImages/' . $service->image1) }}" class="img-fluid w-100"
                                    style="height: 250px; object-fit: cover; border-radius: 5px;" alt="">
                            </div>

                            <div class="card-footer">
                                <h3>{{ $service->name }}</h3>

                                @php
                                    $words = explode(' ', strip_tags($service->description));
                                    $shortDesc = implode(' ', array_slice($words, 0, 10));
                                @endphp

                                <span>{{ $shortDesc }}...</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="/services" class="custom-btn">Explore All Services</a>
            </div>


        </div>
    </section>
    {{-- 
    <section id="news-update-section" style="border: 2px solid #000;" class="news-update-section sec-ptb-100 clearfix">
        <div class="container">
            <div class="row">

                <!-- faq-accordion - start -->
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <!-- section-title - start -->
                    <div class="section-title mb-30">
                        <span class="line-style"></span>
                        <small class="sub-title">find your answer</small>
                        <h2 class="big-title">ask & <strong>questions</strong></h2>
                    </div>
                    <!-- section-title - end -->
                    <div id="faq-accordion" class="faq-accordion">

                        <div class="card">
                            <div class="card-header" id="headingone">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseone"
                                    aria-expanded="true" aria-controls="collapseone">
                                    <span>01.</span> How to join superior Event Management?
                                </button>
                            </div>

                            <div id="collapseone" class="collapse" aria-labelledby="headingone"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Bring people together, or turn your passion into a business. superior Events gives you
                                    everything you need to host your best event yet.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingtwo">
                                <button class="btn" data-toggle="collapse" data-target="#collapsetwo"
                                    aria-expanded="false" aria-controls="collapsetwo">
                                    <span>02.</span> How to make my own event?
                                </button>
                            </div>
                            <div id="collapsetwo" class="collapse show" aria-labelledby="headingtwo"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Bring people together, or turn your passion into a business. superior Events gives you
                                    everything you need to host your best event yet.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingthree">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapsethree"
                                    aria-expanded="false" aria-controls="collapsethree">
                                    <span>03.</span> About the price to make new event?
                                </button>
                            </div>
                            <div id="collapsethree" class="collapse" aria-labelledby="headingthree"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Bring people together, or turn your passion into a business. superior Events gives you
                                    everything you need to host your best event yet.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingfour">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapsefour"
                                    aria-expanded="false" aria-controls="collapsefour">
                                    <span>04.</span> About the price to make new event?
                                </button>
                            </div>
                            <div id="collapsefour" class="collapse" aria-labelledby="headingfour"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Bring people together, or turn your passion into a business. superior Events gives you
                                    everything you need to host your best event yet.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- faq-accordion - end -->

                <!-- latest-blog-wrapper - start -->

                <!-- latest-blog-wrapper - end -->
                <!-- Right Side Big Image -->
                <div class="col-lg-6 col-md-12">
                    <div class="news-image-wrapper">
                        <img src="{{ asset('assets/images/gallery/6.image.jpg') }}" alt="Superior Event"
                            class="img-fluid large-event-image" style="height: 500px">
                    </div>
                </div>

            </div>
        </div>
    </section> --}}

    <section id="faq-section" class="news-update-section sec-ptb-100 clearfix" style="border: 2px solid #000;">
        <div class="container">
            <div class="row">

                <!-- FAQ Accordion -->
                <div class="col-lg-6 col-md-12">
                    <!-- section-title -->
                    <div class="section-title mb-30">
                        <span class="line-style"></span>
                        <small class="sub-title">find your answer</small>
                        <h2 class="big-title">frequently asked <strong>questions</strong></h2>
                    </div>

                    <div id="faq-accordion" class="faq-accordion">

                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseOne"
                                    aria-expanded="true" aria-controls="collapseOne">
                                    <span>01.</span> What type of events does Superior Events manage?
                                </button>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Superior Events specializes in weddings, corporate events, birthday parties, product
                                    launches,
                                    cultural functions, and all kinds of private or social celebrations — customized to your
                                    vision.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseTwo"
                                    aria-expanded="false" aria-controls="collapseTwo">
                                    <span>02.</span> How far in advance should I book my event?
                                </button>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    We recommend booking at least 30–60 days in advance for smooth planning. However, we
                                    also handle
                                    last-minute events with quick setup support depending on date and availability.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseThree"
                                    aria-expanded="false" aria-controls="collapseThree">
                                    <span>03.</span> Do you provide complete event packages?
                                </button>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Yes! We offer full-service event packages that include venue setup, décor, lighting,
                                    sound,
                                    photography, catering, and entertainment — so you can enjoy your event stress-free.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingFour">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseFour"
                                    aria-expanded="false" aria-controls="collapseFour">
                                    <span>04.</span> Can you customize themes and decorations?
                                </button>
                            </div>
                            <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Absolutely! Our creative team designs personalized themes based on your preferences —
                                    from elegant
                                    weddings to corporate vibes or fun festive setups, we make your vision come alive.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingFive">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseFive"
                                    aria-expanded="false" aria-controls="collapseFive">
                                    <span>05.</span> What is the price range for event planning?
                                </button>
                            </div>
                            <div id="collapseFive" class="collapse" aria-labelledby="headingFive"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Our pricing depends on the scale, location, and customization level of your event. We
                                    provide
                                    flexible packages to fit different budgets — without compromising quality and
                                    creativity.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingSix">
                                <button class="btn collapsed" data-toggle="collapse" data-target="#collapseSix"
                                    aria-expanded="false" aria-controls="collapseSix">
                                    <span>06.</span> Do you handle destination or outdoor events?
                                </button>
                            </div>
                            <div id="collapseSix" class="collapse" aria-labelledby="headingSix"
                                data-parent="#faq-accordion">
                                <div class="card-body">
                                    <h3>answer</h3>
                                    Yes, we organize destination and outdoor events anywhere in India — handling logistics,
                                    travel arrangements, decor, and on-site coordination for a seamless experience.
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <!-- End FAQ Accordion -->

                <!-- Right Side Image -->
                <div class="col-lg-6 col-md-12 mt-4 mt-lg-0">
                    <div class="news-image-wrapper">
                        <img src="{{ asset('assets/images/gallery/6.image.jpg') }}" alt="Superior Event"
                            class="img-fluid large-event-image rounded shadow"
                            style="height: 500px; object-fit: cover; width: 100%;">
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section id="contact-section" style="border: 2px solid #000;" class="contact-section sec-ptb-100 clearfix">
        <div class="container">



            <!-- contact-form - start -->
            <div class="contact-form form-wrapper text-center">
                <form action="{{ route('savequery') }}" method="POST">
                    @csrf
                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <!-- section-title - start -->
                            <div class="section-title ">
                                <small class="sub-title">know us</small>
                                <h2 class="big-title">Our experts on your wait</h2>
                            </div>
                            <!-- section-title - end -->
                            <div class="form-item m-1">
                                <input name="name" type="text" placeholder="Your Name" required>
                                <input name="email" type="hidden" value="Home">
                                <input name="country" type="hidden" value="Home">
                            </div>
                            <div class="form-item m-1">
                                <input name="phone" type="tel" placeholder="Phone Number" required>
                            </div>
                            <div class="form-item m-1">
                                <textarea name="message" placeholder="Your Message" required></textarea>
                                <button type="submit" class="custom-btn">send message</button>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12" style="text-align:center;">
                            <img src="{{ asset('assets/real/doit.png') }}" style="width: 80%; height: auto;"
                                alt="">
                        </div>


                    </div>
                </form>
            </div>
            <!-- contact-form - end -->

        </div>
    </section>

    <section id="map-section" class="map-section clearfix" style="border: 2px solid #000;">
        <!-- Google Maps as background -->
        <iframe src="https://www.google.com/maps?q=Superior%20Event%20Management%20Indore&output=embed"
            class="map-background" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>

    </section>
@endsection
@section('jscontent')
@endsection

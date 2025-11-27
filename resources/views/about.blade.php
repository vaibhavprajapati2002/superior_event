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
    </style>
@endsection
@section('content')
    <!-- breadcrumb-section - start
              ================================================== -->
    <section id="breadcrumb-section" class="breadcrumb-section clearfix">
        <div class="jarallax" style="background-image: url(assets/images/breadcrumb/event11.jpg);">
            <div class="overlay-black">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-12 col-sm-12">

                            <!-- breadcrumb-title - start -->
                            <div class="breadcrumb-title text-center mb-50">
                                <span class="sub-title">“the heart behind every celebration”</span>
                                <h2 class="big-title" style="text-transform: none;"><strong
                                        style="text-transform: uppercase;">about</strong> superior events</h2>
                            </div>
                            <!-- breadcrumb-title - end -->


                            <!-- breadcrumb-list - start -->
                            <div class="breadcrumb-list">
                                <ul>
                                    <li class="breadcrumb-item"><a href="/" class="breadcrumb-link">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">about us</li>
                                </ul>
                            </div>
                            <!-- breadcrumb-list - end -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-section - end
              ================================================== -->





    <!-- our-management-section - start
              ================================================== -->
    <section id="our-management-section" class="our-management-section bg-gray-light sec-ptb-100 clearfix">
        <div class="container">
            <div class="row">

                <!-- section-title - start -->
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="section-title text-left mb-50 sr-fade1">
                        <small class="sub-title">we are superior events</small>
                        <h2 class="big-title"><strong>No.1</strong> Events Management</h2>
                        <a href="#!" class="custom-btn">
                            get started!
                        </a>
                    </div>
                </div>
                <!-- section-title - end -->

                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="row">

                        <!-- management-item - start -->
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="management-item sr-fade2">
                                <div class="item-title">
                                    <h3 class="title-text">
                                        superior meaning
                                    </h3>
                                </div>
                                <p class="black-color mb-30">
                                <ul>
                                    <li>superior, derived from Sanskrit, translates to "Radiant." Opting for superior
                                        signifies embracing radiance.</li>
                                    <li>The vibrant sun rays symbolize the array of events and experiences we craft.</li>
                                    <li>The curved line embodies our tagline, symbolizing the collaborative journey from us
                                        to you: Your story, our creativity.</li>
                                    <li>The logo serves as a cultural reminder of my identity.</li>
                                </ul>
                                </p>
                                <p class="black-color m-0">
                                    <strong>
                                        <i>
                                            Your story, our creativity.
                                        </i>
                                    </strong>
                                </p>
                            </div>
                        </div>
                        <!-- management-item - end -->

                        <!-- management-item - start -->
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <div class="management-item sr-fade3">
                                <div class="item-title">
                                    <h3 class="title-text">
                                        our vision
                                    </h3>
                                </div>
                                <p class="black-color mb-30">
                                <ul>
                                    <li>Our vision is to create unforgettable experiences that leave a lasting impact on our
                                        clients and guests, exceeding their expectations every time.</li>
                                    <li>Our vision is centered around our clients, aiming to understand their needs and
                                        preferences deeply to tailor events that truly reflect their vision and goals.</li>
                                    <li>At superior Events, we believe in celebrating diversity and fostering an inclusive
                                        environment where everyone feels welcome and valued, regardless of background or
                                        identity.</li>
                                </ul>
                                </p>
                                <p class="black-color m-0">
                                    <strong>
                                        <i>
                                            Your story, our creativity.
                                        </i>
                                    </strong>
                                </p>
                            </div>
                        </div>
                        <!-- management-item - end -->

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- our-management-section - end
              ================================================== -->





    <!-- speaker-section - start
              ================================================== -->
    <section id="speaker-section" class="speaker-section clearfix"
        style="background-image: url(assets/images/speaker/back.webp);">
        <div class="overlay-white">
            <div class="container">

                <!-- speaker-carousel - start -->
                <div class="speaker-carousel">
                    <div class="slider-for">

                        <div class="item">
                            <div class="row">

                                <!-- speaker-image - start -->
                                <div class="col-lg-6">
                                    <div class="speaker-image image-wrapper text-center">
                                        <img src="assets/real/me.jpeg" alt="Image_not_found">
                                        <span class="speaker-name" style="color:black;"><strong>Pradhumna</strong>
                                            Jain</span>
                                    </div>
                                </div>
                                <!-- speaker-image - end -->

                                <!-- speaker-content - start -->
                                <div class="col-lg-6">
                                    <div class="speaker-content">

                                        <!-- section-title - start -->
                                        <div class="section-title text-left mb-50">
                                            <span class="line-style"></span>
                                            <small class="sub-title">meet our founder</small>
                                            <h2 class="big-title">Creative <strong>Entrepreneur </strong></h2>
                                        </div>
                                        <!-- section-title - end -->

                                        <div class="speaker-info">
                                            <div class="speaker-title mb-30">
                                                <span class="speaker-name"><strong>Pradhumna </strong> Jain</span>
                                                <span class="work-experienc yellow-color"><strong>Artist</strong>
                                                </span>
                                            </div>
                                            <p class="black-color mb-30"><b>
                                                    A confident and expressive professional with strong expertise in
                                                    anchoring and event management.
                                                    With years of experience on stage and in the event industry, I
                                                    specialize in engaging audiences, hosting events with excellence, and
                                                    managing every detail with creativity and precision.
                                                    <br>
                                                    My passion, dedication, and hands-on experience in both anchoring and
                                                    event planning have enabled Superior Events to innovate, organize, and
                                                    deliver memorable and seamlessly executed experiences.
                                                </b></p>
                                            <div class="speaker-social-network ul-li">
                                                <h3 class="title title-medium mb-15">
                                                    <strong>Social</strong> Network
                                                </h3>
                                                <ul>
                                                    <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                                    <li><a href="#!"><i class="fab fa-twitter"></i></a></li>
                                                    <li><a href="#!"><i class="fab fa-twitch"></i></a></li>
                                                    <li><a href="#!"><i class="fab fa-google-plus-g"></i></a></li>
                                                    <li><a href="#!"><i class="fab fa-instagram"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- speaker-content - end -->

                            </div>
                        </div>

                    </div>


                </div>
                <!-- speaker-carousel - end -->

            </div>
        </div>
    </section>
    <!-- speaker-section - end
              ================================================== -->


    <!-- award-section - start
         ================================================== -->
    <section id="award-section" class="award-section sec-ptb-100 clearfix">
        <div class="container">
            <div class="row">

                <!-- company-age - start -->
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="company-age sr-fade1" style="background-image: url(assets/images/about/why.jpg);">
                        <div class="banner-img">
                            {{-- <img src="assets/images/about/why.webp" alt="Image_not_found"> --}}
                        </div>
                    </div>
                </div>
                <!-- company-age - end -->

                <div class="col-lg-6 col-md-12 col-sm-12">
                    <!-- section-title - start -->
                    <div class="section-title text-left mb-80 sr-fade1">
                        <small class="sub-title">why choose superior ?</small>
                        <h2 class="big-title">superior Events <strong>Advantages</strong></h2>
                    </div>
                    <!-- section-title - end -->

                    <!-- awaed-item-area - start -->
                    <div class="awaed-item-area sr-fade2">
                        <span class="arrow-up">
                            <i class="fas fa-chevron-circle-up"></i>
                        </span>
                        <span class="arrow-down">
                            <i class="fas fa-chevron-circle-down"></i>
                        </span>
                        <div class="awaed-wrapper">

                            <!-- awaed-item - start -->
                            <div class="awaed-item">
                                <div class="awaed-content">
                                    <h3 class="awaed-title">
                                        <span class="awaed-date">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                        Because we don’t cost the galaxy.
                                    </h3>
                                    <p class="m-0">
                                        Events are an experience, with a minimal budget and maximum satisfaction, we
                                        guarantee an unforgettable experience!
                                    </p>
                                </div>
                            </div>
                            <!-- awaed-item - end -->

                            <!-- awaed-item - start -->
                            <div class="awaed-item">
                                <div class="awaed-content">
                                    <h3 class="awaed-title">
                                        <span class="awaed-date">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                        Because we’re easy to work with
                                    </h3>
                                    <p class="m-0">
                                        Understanding your story, needs and ideas are our topmost priority. We have a
                                        friendly team’s focus is to provide an event that matches your specificity and
                                        creativity.
                                    </p>
                                </div>
                            </div>
                            <!-- awaed-item - end -->

                            <!-- awaed-item - start -->
                            <div class="awaed-item">
                                <div class="awaed-content">
                                    <h3 class="awaed-title">
                                        <span class="awaed-date">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                        Because we’re creative and unique
                                    </h3>
                                    <p class="m-0">
                                        We explore, innovate and execute.
                                    </p>
                                </div>
                            </div>
                            <!-- awaed-item - end -->

                            <!-- awaed-item - start -->
                            <div class="awaed-item">
                                <div class="awaed-content">
                                    <h3 class="awaed-title">
                                        <span class="awaed-date">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                        We personalise your designs
                                    </h3>
                                    <p class="m-0">
                                        Each event is a fresh start for us as we don’t believe in copy pasting ideas and
                                        designs for multiple events. Your events are designed only for you, keeping in mind
                                        your story, by us.
                                    </p>
                                </div>
                            </div>
                            <!-- awaed-item - end -->

                            <!-- awaed-item - start -->
                            <div class="awaed-item">
                                <div class="awaed-content">
                                    <h3 class="awaed-title">
                                        <span class="awaed-date">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                                        Because we focus on results
                                    </h3>
                                    <p class="m-0">
                                        Our positive mindset and hardwork is only to make your special day memorable for
                                        YOU.
                                    </p>
                                </div>
                            </div>
                            <!-- awaed-item - end -->

                        </div>
                    </div>
                    <!-- awaed-item-area - end -->
                </div>

            </div>
        </div>
    </section>
    <!-- award-section - end
         ================================================== -->




    <!-- google map - start
              ================================================== -->
    <section id="map-section" class="map-section clearfix" style="border: 2px solid #000;">
        <!-- Google Maps as background -->
        <iframe src="https://www.google.com/maps?q=Superior%20Event%20Management%20Indore&output=embed"
            class="map-background" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>

    </section>
    <!-- google map - end
              ================================================== -->
@endsection
@section('jscontent')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#about').addClass("active");
        });
    </script>
@endsection

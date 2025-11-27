<!DOCTYPE html>
<html lang="en">


<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>Superior Events</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- fraimwork - css include -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- icon css include -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/fontawesome-all.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/flaticon.css') }}">

    <!-- carousel css include -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/slick-theme.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/owl.theme.default.min.css') }}">

    <!-- others css include -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/jquery.mCustomScrollbar.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/calendar.css') }}">

    <!-- color switcher css include -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/colors/style-switcher.css') }}">
    <link id="color_theme" rel="stylesheet" type="text/css" href="{{ asset('assets/css/colors/default.css') }}">

    <!-- custom css include -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <style>
        .whatsapp-icon {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 9999;
            /* Ensure the icon is above other content */
        }

        .whatsapp-icon img {
            width: 50px;
            /* Adjust the size of the icon as needed */
            height: auto;
        }

        /* Fullscreen loader container */
        /* Full page setup */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            /* center loader */
            justify-content: center;
            align-items: center;
            background-color: #1D1F20;
            z-index: 9999;
            /* on top of all content */
        }

        /* Loader styling */
        .loader {
            animation: rotate 1s infinite;
            height: 50px;
            width: 50px;
            position: relative;
        }

        .loader:before,
        .loader:after {
            border-radius: 50%;
            content: '';
            display: block;
            height: 20px;
            width: 20px;
            position: absolute;
        }

        .loader:before {
            animation: ball1 1s infinite;
            background-color: #cb2025;
            box-shadow: 30px 0 0 #f8b334;
            bottom: 0;
        }

        .loader:after {
            animation: ball2 1s infinite;
            background-color: #00a096;
            box-shadow: 30px 0 0 #97bf0d;
            top: 0;
        }

        /* Animations */
        @keyframes rotate {
            0% {
                transform: rotate(0deg) scale(0.8);
            }

            50% {
                transform: rotate(360deg) scale(1.2);
            }

            100% {
                transform: rotate(720deg) scale(0.8);
            }
        }

        @keyframes ball1 {
            0% {
                box-shadow: 30px 0 0 #f8b334;
                bottom: 0;
            }

            50% {
                box-shadow: 0 0 0 #f8b334;
                transform: translate(15px, 15px);
                bottom: 10px;
            }

            100% {
                box-shadow: 30px 0 0 #f8b334;
                bottom: 0;
            }
        }

        @keyframes ball2 {
            0% {
                box-shadow: 30px 0 0 #97bf0d;
                top: 0;
            }

            50% {
                box-shadow: 0 0 0 #97bf0d;
                transform: translate(15px, 15px);
                top: -10px;
            }

            100% {
                box-shadow: 30px 0 0 #97bf0d;
                top: 0;
            }
        }
    </style>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-10F3BJLXLS"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-10F3BJLXLS');


        window.addEventListener('load', function() {
            const loader = document.getElementById('preloader');
            loader.style.display = 'none';
            document.body.style.overflow = 'auto'; // re-enable scrolling
        });
    </script>
    @yield('csscontent')
</head>


<body>




    <!-- backtotop - start -->
    <div id="thetop" class="thetop"></div>
    <div class='backtotop'>
        <a href="#thetop" class='scroll'>
            <i class="fas fa-angle-double-up"></i>
        </a>
    </div>
    <!-- backtotop - end -->

    <!-- preloader - start -->
    {{-- <div id="preloader" style="display: flex; justify-content: center; align-items: center;">
        <!--    <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> -->

        <!--<dotlottie-player src="https://lottie.host/a66cd160-05ba-4d17-a02f-c9c6060880ab/1b262WolEo.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></dotlottie-player>-->
        <!--<script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> -->

        <!--<dotlottie-player src="https://lottie.host/be8e1e4b-aad0-4961-9201-1d1fd3b24b39/Ss5Uwjlbox.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></dotlottie-player>-->
        <!--<script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> -->

        <!--<dotlottie-player src="https://lottie.host/58f60841-5c3a-41ef-8bd2-c58f51543a1a/0e68wN86Sv.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></dotlottie-player>-->
        <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>

        <dotlottie-player src="https://lottie.host/8ff3690b-9734-4e7b-b6ba-77de75aaff7a/zsxgIzN58V.json"
            background="transparent" speed="1" style="width: 300px; height: 300px;" loop
            autoplay></dotlottie-player>
    </div> --}}



    <!-- Loader Start -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <!-- Loader End -->


    <!-- preloader - end -->




    <section id="header-1">

        <!-- header-section - start
        ================================================== -->
        <header id="header-section" class="header-section sticky-header-section not-stuck clearfix">
            <!-- header-bottom - start -->
            <div class="header-bottom">
                <div class="container">
                    <div class="row">

                        <!-- site-logo-wrapper - start -->
                        <div class="col-lg-3">
                            <div class="site-logo-wrapper">
                                <a href="/" class="logo">
                                    <img src="{{ asset('assets/real/logo1.png') }}" alt="logo_not_found"
                                        style="">
                                </a>
                            </div>
                        </div>
                        <!-- site-logo-wrapper - end -->

                        <!-- mainmenu-wrapper - start -->
                        <div class="col-lg-9" style="margin-top: 20px;">
                            <div class="mainmenu-wrapper" id="navlink">
                                <div class="row">

                                    <!-- menu-item-list - start -->
                                    <div class="col-lg-10">
                                        <div class="menu-item-list ul-li clearfix">
                                            <ul>
                                                <li>
                                                    <a href="/" class="nav-link">home</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('about') }}" class="nav-link">about us</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('services') }}" class="nav-link">services</a>
                                                </li>
                                                <li>
                                                    <a href="{{ route('gallery') }}" class="nav-link">gallery</a>
                                                </li>
                                                
                                                <li>
                                                    <a href="{{ route('contact') }}" class="nav-link">contact us</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- menu-item-list - end -->



                                </div>
                            </div>
                        </div>
                        <!-- mainmenu-wrapper - end -->

                    </div>
                </div>
            </div>
            <!-- header-bottom - end -->
        </header>
        <!-- header-section - end
        ================================================== -->





        <!-- altranative-header - start
        ================================================== -->
        <div class="header-altranative">
            <div class="container">
                <div class="logo-area float-left">
                    <a href="/">
                        <img src="{{ asset('assets/real/logo1.png') }}" alt="logo_not_found">
                    </a>
                </div>

                <button type="button" id="sidebarCollapse" class="alt-menu-btn float-right">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- sidebar menu - start -->
            <div class="sidebar-menu-wrapper">
                <div id="sidebar" class="sidebar">
                    <span id="sidebar-dismiss" class="sidebar-dismiss">
                        <i class="fas fa-arrow-left"></i>
                    </span>

                    <div class="sidebar-header">
                        <a href="#!">
                            <img src="{{ asset('assets/real/logo1.png') }}" alt="logo_not_found">
                        </a>
                    </div>



                    <!-- main-pages-links - start -->
                    <div class="menu-link-list main-pages-links">
                        <ul>
                            <li>
                                <a href="/">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    About Us
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('services') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Services
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('gallery') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Gallery
                                </a>
                            </li>
                           
                            <li>
                                <a href="{{ route('contact') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Contact Us
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- main-pages-links - end -->


                    <!-- social-links - start -->
                    <div class="social-links">
                        <h2 class="menu-title">get in touch</h2>
                        <div class="mb-15">
                            <h3 class="contact-info">
                                <i class="fas fa-phone"></i>
                                700918367, 9425051271
                            </h3>
                            <h3 class="contact-info">
                                <i class="fas fa-envelope"></i>
                                info@superiorevents.in
                            </h3>
                        </div>
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/people/Rochevents/61559071845422/"
                                    target="_blank"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-twitch"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-google-plus-g"></i></a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/rochevents1/" target="_blank"><i
                                        class="fab fa-instagram"></i></a>
                            </li>
                        </ul>
                        <a href="{{ route('contact') }}" class="contact-btn">contact us</a>
                    </div>
                    <!-- social-links - end -->

                    <div class="overlay"></div>
                </div>
            </div>
            <!-- sidebar menu - end -->
        </div>
        <!-- altranative-header - end
        ================================================== -->
    </section>

    <section id="header-2">
        <!-- header-section - start
            ================================================== -->
        <header id="header-section" class="header-section default-header-section auto-hide-header clearfix">

            <!-- header-top - start -->
            <div class="header-top">
                <div class="container">
                    <div class="row">

                        <!-- basic-contact - start -->
                        <div class="col-lg-6">
                            <div class="basic-contact">
                                <ul>
                                    <li>
                                        <a href="#!">
                                            <i class="fas fa-envelope"></i>
                                            info@superiorevents.in
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#!">
                                            <i class="fas fa-phone"></i>
                                            7000918367
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- basic-contact - end -->


                    </div>
                </div>
            </div>
            <!-- header-top - end -->

            <!-- header-bottom - start -->
            <div class="header-bottom" style="background: #000; padding: 20px;">
                <div class="container">
                    <div class="row">

                        <!-- site-logo-wrapper - start -->
                        <div class="col-lg-3">
                            <div class="site-logo-wrapper">
                                <a href="/" class="logo">
                                    <img src="{{ asset('assets/real/logo1.png') }}" alt="logo_not_found">
                                </a>
                            </div>
                        </div>
                        <!-- site-logo-wrapper - end -->

                        <!-- mainmenu-wrapper - start -->
                        <div class="col-lg-9">
                            <div class="mainmenu-wrapper">
                                <div class="row" style="margin-top: 20px;">

                                    <!-- menu-item-list - start -->
                                    <div class="col-lg-10">
                                        <div class="menu-item-list ul-li clearfix navbar">
                                            <ul>
                                                <li>
                                                    <a href="/" class="nav-link">home</a>
                                                </li>
                                                <li id="about">
                                                    <a href="{{ route('about') }}" class="nav-link">about us</a>
                                                </li>
                                                <li id="service">
                                                    <a href="{{ route('services') }}" class="nav-link">services</a>
                                                </li>
                                                <li id="gallery">
                                                    <a href="{{ route('gallery') }}" class="nav-link">gallery</a>
                                                </li>
                                              
                                                <li id="contact">
                                                    <a href="{{ route('contact') }}" class="nav-link">contact us</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- menu-item-list - end -->

                                </div>
                            </div>
                        </div>
                        <!-- mainmenu-wrapper - end -->

                    </div>
                </div>
            </div>
            <!-- header-bottom - end -->

        </header>
        <!-- header-section - end
            ================================================== -->





        <!-- altranative-header - start
            ================================================== -->
        <div class="header-altranative">
            <div class="container">
                <div class="logo-area float-left">
                    <a href="/">
                        {{-- <img src="assets/images/RochLogo.png" alt="logo_not_found"> --}}
                    </a>
                </div>

                <button type="button" id="sidebarCollapse2" class="alt-menu-btn float-right">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- sidebar menu - start -->
            <div class="sidebar-menu-wrapper">
                <div id="sidebar2" class="sidebar">
                    <span id="sidebar-dismiss2" class="sidebar-dismiss">
                        <i class="fas fa-arrow-left"></i>
                    </span>

                    <div class="sidebar-header">
                        <a href="/">
                            <img src="assets/images/RochLogo.png" alt="logo_not_found">
                        </a>
                    </div>



                    <!-- main-pages-links - start -->
                    <div class="menu-link-list main-pages-links">
                        <ul>
                            <li>
                                <a href="/">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    About Us
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('services') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Services
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('gallery') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Gallery
                                </a>
                            </li>
                          
                            <li>
                                <a href="{{ route('contact') }}">
                                    <span class="icon"><i class="fas fa-home"></i></span>
                                    Contact Us
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- main-pages-links - end -->





                    <!-- social-links - start -->
                    <div class="social-links">
                        <h2 class="menu-title">get in touch</h2>
                        <div class="mb-15">
                            <h3 class="contact-info">
                                <i class="fas fa-phone"></i>
                                700918367
                            </h3>
                            <h3 class="contact-info">
                                <i class="fas fa-envelope"></i>
                                info@superiorevents.in
                            </h3>
                        </div>
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/people/Rochevents/61559071845422/"
                                    target="_blank"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-twitch"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-google-plus-g"></i></a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/rochevents1/" target="_blank"><i
                                        class="fab fa-instagram"></i></a>
                            </li>
                        </ul>
                        <a href="{{ route('contact') }}" class="contact-btn">contact us</a>
                    </div>
                    <!-- social-links - end -->

                    <div class="overlay"></div>
                </div>
            </div>
            <!-- sidebar menu - end -->
        </div>
        <!-- altranative-header - end
            ================================================== -->
    </section>

    <div id="wp">
        @yield('content')
    </div>

    <a href="#" class="whatsapp-icon" onclick="openWhatsApp()" style="display: inline;">
        <img src="{{ asset('assets/real/whatsapp1.png') }}" style="width:75px; height:auto;" alt="WhatsApp">
    </a>

    <!-- footer-section2 - start
        ================================================== -->
    <footer id="footer-section" class="footer-section footer-section2 clearfix ">

        <!-- footer-top - start -->
        <div class="footer-top sec-ptb-100 clearfix" style="background-color: #682601 !important;">
            <div class="container">
                <div class="row">

                    <!-- about-wrapper - start -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="about-wrapper">

                            <!-- site-logo-wrapper - start -->
                            <div class="site-logo-wrapper mb-30">
                                <a href="/" class="logo">
                                    <img src="{{ asset('assets/real/logo2.png') }}" alt="logo_not_found">
                                </a>
                            </div>
                            <!-- site-logo-wrapper - end -->

                            <!-- basic-info - start -->
                            <div class="basic-info ul-li-block mb-50">
                                <ul>
                                    <li>
                                        <i class="fas fa-map-marker-alt" style="color: white;"></i>
                                        11, Sukhdev Nagar Ext.No.1, Opposit of MP Public School, Airposrt Road, INDORE
                                        -5
                                    </li>
                                    <li>
                                        <i class="fas fa-envelope" style="color: white;"></i>
                                        <a href="mailto:info@rochevents.in">info@superiorevents.in</a>
                                    </li>
                                    <li>
                                        <i class="fas fa-phone" style="color: white;"></i>
                                        <a href="tel: +91 9916677990">7000918367</a>
                                        <i class="fas fa-phone" style="color: white;"></i>
                                        <a href="tel: +91 9916677990">9425051271</a>
                                    </li>
                                </ul>
                            </div>
                            <!-- basic-info - end -->

                            <!-- social-links - start -->
                            <div class="social-links ul-li">
                                <h3 class="social-title">network</h3>
                                <ul style="color: white;">
                                    <li>
                                        <a href="https://www.facebook.com" target="_blank" style="color: white;"><i
                                                style="color: white;" class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="https://www.instagram.com" target="_blank"><i
                                                class="fab fa-instagram" style="color: white;"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <!-- social-links - end -->

                        </div>
                    </div>
                    <!-- about-wrapper - end -->

                    <!-- usefullinks-wrapper - start -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="usefullinks-wrapper ul-li-block"style="color: white !important ;">
                            <h3 class="footer-item-title">
                                useful <strong>links</strong>
                            </h3>
                            <ul style="color: white !important ;">
                                <li><a href="{{ route('about') }}" style="color: white !important ;">About Superior
                                        Events</a></li>
                                <li><a href="{{ route('about') }}" style="color: white !important ;">Disclaimer</a>
                                </li>
                                <li><a href="{{ route('contact') }}" style="color: white !important ;">Contact us</a>
                                </li>
                                <li><a href="{{ route('contact') }}" style="color: white !important ;">Events
                                        Schedule</a></li>
                                <li><a href="{{ route('contact') }}" style="color: white !important ;">Sponsors</a>
                                </li>
                                {{-- <li><a href="{{route('contact')}}">Venues</a></li> --}}
                                {{-- <li><a href="{{route('contact')}}">Tickets</a></li> --}}
                                {{-- <li><a href="{{route('contact')}}">Pricing Plans</a></li> --}}
                            </ul>

                        </div>
                    </div>
                    <!-- usefullinks-wrapper - end -->

                    <!-- instagram-wrapper - start -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="instagram-wrapper ul-li">
                            <h3 class="footer-item-title">
                                Superior Events <strong>instagram</strong>
                            </h3>
                            <ul>
                                <li class="image-wrapper">
                                    <img src="{{ asset('assets/images/footer/instagram/img1.png') }}"
                                        alt="Image_not_found">
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li class="image-wrapper">
                                    <img src="{{ asset('assets/images/footer/instagram/img2.png') }}"
                                        alt="Image_not_found">
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li class="image-wrapper">
                                    <img src="{{ asset('assets/images/footer/instagram/img3.png') }}"
                                        alt="Image_not_found">
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li class="image-wrapper">
                                    <img src="{{ asset('assets/images/footer/instagram/img4.png') }}"
                                        alt="Image_not_found">
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li class="image-wrapper">
                                    <img src="{{ asset('assets/images/footer/instagram/img5.png') }}"
                                        alt="Image_not_found">
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                                <li class="image-wrapper">
                                    <img src="{{ asset('assets/images/footer/instagram/img6.png') }}"
                                        alt="Image_not_found">
                                    <a href="#!"><i class="fab fa-instagram"></i></a>
                                </li>
                            </ul>
                            <h4 class="followus-link" style="color: white;">
                                Follow Our Instagram <a style="color: white;"href="https://www.instagram.com target="_blank">superior1</a>
                            </h4>
                        </div>
                    </div>
                    <!-- instagram-wrapper - end -->

                </div>
            </div>
        </div>
        <!-- footer-top - end -->

        <div class="footer-bottom" style="background-color: #361705 !important;">
            <div class="container">
                <div class="row">

                    <!-- copyright-text - start -->
                    <div class="col-lg-7 col-md-12 col-sm-12">
                        <div class="copyright-text">
                            <p class="m-0" style="color: white;">©2024 <a href="#!" class="site-link"
                                    style="color: white;">superiorevent.com</a> all right
                                reserved, made with <i class="fas fa-heart" style="color: white;"></i> by <a
                                    href="https://www.intouchsoftware.co.in/" class="author-link"
                                    style="color: white;" target="_blank"><strong>InTouch Software
                                        Solutions</strong></a></p>

                        </div>
                    </div>
                    <!-- copyright-text - end -->

                    <!-- footer-menu - start -->
                    <div class="col-lg-5 col-md-12 col-sm-12">
                        <div class="footer-menu">
                            <ul>
                                <li><a href="{{ route('contact') }}" style="color: white;">Contact us</a></li>
                                <li><a href="{{ route('about') }}" style="color: white;">About us</a></li>
                                <li><a href="#!"style=" color: white;">Site map</a></li>
                                <li><a href="{{ route('privacy-policy') }}"style="color: white;">Privacy policy</a>
                                </li>
                                </ul>
                        </div>
                    </div>
                    <!-- footer-menu - end -->

                </div>
            </div>
        </div>

    </footer>
    <!-- footer-section2 - end
        ================================================== -->










    <!-- fraimwork - jquery include -->
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

    <!-- carousel jquery include -->
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>

    <!-- map jquery include -->
    <script src="{{ asset('assets/js/gmap3.min.js') }}"></script>
    <script src="http://maps.google.com/maps/api/js?key=AIzaSyC61_QVqt9LAhwFdlQmsNwi5aUJy9B2SyA"></script>

    <!-- calendar jquery include -->
    <script src="{{ asset('assets/js/atc.min.js') }}"></script>

    <!-- others jquery include -->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/jarallax.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>

    <!-- gallery img loaded - jqury include -->
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>

    <!-- multy count down - jqury include -->
    <script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>

    <!-- color panal - jqury include -->
    <!--<script src="{{ asset('assets/js/style-switcher.js') }}"></script>-->

    <!-- custom jquery include -->
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // Get the current URL
            var currentUrl = window.location.href;

            // Add click event listeners to all nav links with class 'nav-link'
            $(".nav-link").click(function() {
                // Remove 'active' class from all nav links
                $(".nav-link").removeClass("active");

                // Add 'active' class to the clicked link
                $(this).addClass("active");
            });

            // Iterate through each nav link to find the one corresponding to the current page
            $(".nav-link").each(function() {
                var linkUrl = $(this).attr("href");

                // Check if the link URL matches the current URL
                if (currentUrl.includes(linkUrl)) {
                    // Add 'active' class to the link corresponding to the current page
                    $(this).addClass("active");
                }
            });
        });
    </script>
    <script>
        function openWhatsApp() {
            const phone = '919425051271'; // without + or spaces
            const message = encodeURIComponent('Hi');
            const url = `https://api.whatsapp.com/send?phone=${phone}&text=${message}`;

            // Check if user is on mobile or desktop
            if (/Android|iPhone|iPad|iPod|Windows Phone/i.test(navigator.userAgent)) {
                // Open in WhatsApp mobile app
                window.open(url, '_blank');
            } else {
                // Open in WhatsApp Web
                window.open(`https://web.whatsapp.com/send?phone=${phone}&text=${message}`, '_blank');
            }
        }
    </script>
    @yield('jscontent')



</body>

</html>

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

    .map-section {
        position: relative;
        width: 100%;
        height: 500px;
        overflow: hidden;
    }

    /* Google Map as background */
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
        color: #fff;
        padding: 30px;
    }

    /* ================= TRIANGLE ANIMATION BACKGROUND ================= */
    #breadcrumb-section {
        position: relative;
        height: 400px; /* adjust height */
        overflow: hidden;
        background: black;
        background-image: radial-gradient(circle at center, white 0%, #222 10%, black 60%);
    }

    #breadcrumb-section .wrap {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        perspective: 800px;
        transform-style: preserve-3d;
        z-index: 0; /* behind content */
        pointer-events: none;
    }

    #breadcrumb-section .tri {
        height: 0;
        width: 0;
        position: absolute;
        top: 50%;
        left: 50%;
        border-top: 0 solid red; /* will be set dynamically in JS */
        border-left: 0 solid transparent;
        border-right: 0 solid transparent;
        margin-left: 0;
        margin-top: 0;
        opacity: 0;
    }

    /* Ensure content above triangles */
    #breadcrumb-section .overlay-black {
        position: relative;
        z-index: 1;
    }

</style>
@endsection

@section('content')
<!-- breadcrumb-section - start -->
<section id="breadcrumb-section" class="breadcrumb-section clearfix">

    <!-- TRIANGLE BACKGROUND -->
    <div class="wrap">
        @for ($i = 0; $i < 200; $i++)
            <div class="tri"></div>
        @endfor
    </div>

    <div class="overlay-black">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-12 col-sm-12">

                    <!-- breadcrumb-title - start -->
                    <div class="breadcrumb-title text-center mb-50">
                        <span class="sub-title">contact us now</span>
                        <h2 class="big-title" style="color:#7b360A !important;">keep <strong>in touch</strong></h2>
                    </div>
                    <!-- breadcrumb-title - end -->

                    <!-- breadcrumb-list - start -->
                    <div class="breadcrumb-list">
                        <ul>
                            <li class="breadcrumb-item"><a href="{{Route('index_main')}}" class="breadcrumb-link">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">contact us</li>
                        </ul>
                    </div>
                    <!-- breadcrumb-list - end -->

                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb-section - end -->

<!-- contact-section - start -->
<section id="contact-section" class="contact-section sec-ptb-100 clearfix">
    <div class="container">
        <!-- section-title - start -->
        <div class="section-title mb-50">
            <small class="sub-title">contact us</small>
            <h2 class="big-title">Keep in touch <strong>with superior</strong></h2>
        </div>
        <!-- section-title - end -->

        <!-- contact-form - start -->
        <div class="contact-form form-wrapper text-center">
            <form action="{{ route('savequery') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-item">
                            <input name="name" type="text" placeholder="Your Name" required>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-item">
                            <input name="email" type="email" placeholder="Email Address" required>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-item">
                            <input name="country" type="text" placeholder="Your Country" required>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-item">
                            <input name="phone" type="tel" placeholder="Phone Number" required>
                        </div>
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <textarea name="message" placeholder="Your Message" required></textarea>
                        <button type="submit" class="custom-btn">send mail</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- contact-form - end -->
    </div>
</section>
<!-- contact-section - end -->

<!-- google map - start -->
<section id="map-section" class="map-section clearfix" style="border: 2px solid #000;">
    <iframe src="https://www.google.com/maps?q=Superior%20Event%20Management%20Indore&output=embed"
        class="map-background" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>
<!-- google map - end -->
@endsection

@section('jscontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function (){
        $('#contact').addClass("active");
    });

    window.onload = function() {
        const total = 200;
        const time = 10000; // 10s

        document.querySelectorAll('#breadcrumb-section .tri').forEach((tri, i) => {
            const size = Math.random() * 50;
            const rotate = Math.random() * 360;
            const x = (Math.random() - 0.5) * 1000;
            const y = (Math.random() - 0.5) * 1000;
            const z = 1000;

            tri.style.borderTop = `${size}px solid hsl(${Math.random()*360},100%,50%)`;
            tri.style.borderLeft = `${size}px solid transparent`;
            tri.style.borderRight = `${size}px solid transparent`;
            tri.style.marginLeft = `${-size/2}px`;
            tri.style.marginTop = `${-size/2}px`;

            const keyframes = [
                { transform: `rotate(${rotate*1.5}deg) translate3d(${x}px, ${y}px, ${z}px) scale(1)`, opacity: 1 },
                { transform: `rotate(${rotate*1.5}deg) translate3d(0,0,-1500px) scale(0)`, opacity: 0 }
            ];

            tri.animate(keyframes, {
                duration: time,
                iterations: Infinity,
                delay: i * -(time/total)
            });
        });
    };
</script>
@endsection

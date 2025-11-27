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

    /* ===== Gallery Section Styling ===== */
    .grid-item {
        overflow: hidden;
        border-radius: 10px;
        position: relative;
        transition: transform 0.3s ease;
    }

    .grid-item img {
        width: 100%;
        height: 280px; /* Fixed height for uniform grid */
        object-fit: cover;
        border-radius: 10px;
        transition: transform 0.4s ease, filter 0.4s ease;
    }

    .grid-item:hover img {
        transform: scale(1.05);
        filter: brightness(90%);
    }

    .grid-item .item-content {
        position: absolute;
        bottom: 10px;
        left: 10px;
        color: #fff;
        background: rgba(0, 0, 0, 0.5);
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 14px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .grid-item img {
            height: 200px;
        }
    }
</style>
@endsection

@section('content')
<!-- breadcrumb-section -->
<section id="breadcrumb-section" class="breadcrumb-section clearfix">
    <div class="jarallax" style="background-image: url('{{ asset('assets/images/breadcrumb/0.breadcrumb-bg.jpg') }}');">
        <div class="overlay-black">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="breadcrumb-title text-center mb-50">
                            <span class="sub-title">event gallery</span>
                            <h2 class="big-title">superior Events <strong>gallery</strong></h2>
                        </div>
                        <div class="breadcrumb-list">
                            <ul>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('index_main') }}" class="breadcrumb-link">Home</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">superior gallery</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- event-gallery-section -->
<section id="event-gallery-section" class="event-gallery-section sec-ptb-100 clearfix">
    <div class="container">

        <div class="button-group filters-button-group mb-30 text-center">
            <button class="button is-checked" data-filter="*">
                <i class="fas fa-star"></i>
                <strong>All</strong> Gallery
            </button>
        </div>

        <!-- Responsive Gallery Grid -->
        <div class="row">
            @foreach ($images as $image)
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="grid-item photo-gallery" data-category="photo-gallery">
                        <a class="popup-link" href="{{ asset('EventsImages/' . $image) }}">
                            <img src="{{ asset('EventsImages/' . $image) }}" alt="Event Image">
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
@endsection

@section('jscontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#gallery').addClass("active");
    });
</script>
@endsection

{{-- @extends('index-main')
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
@endsection
@section('content')
<!-- breadcrumb-section - start
      ================================================== -->
<section id="breadcrumb-section" class="breadcrumb-section clearfix">
    <div class="jarallax" style="background-image: url(assets/images/breadcrumb/0.breadcrumb-bg.jpg);">
        <div class="overlay-black">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-12 col-sm-12">

                        <!-- breadcrumb-title - start -->
                        <div class="breadcrumb-title text-center mb-50">
                            <span class="sub-title">Your Story Our Creativity</span>
                            <h2 class="big-title" style="text-transform: lowercase;">superior Events <strong style="text-transform: uppercase;">gallery</strong></h2>
                        </div>
                        <!-- breadcrumb-title - end -->

                        <!-- breadcrumb-list - start -->
                        <div class="breadcrumb-list">
                            <ul>
                                <li class="breadcrumb-item"><a href="{{Route('index_main')}}" class="breadcrumb-link">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">superior gallery</li>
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








<!-- event-gallery-section - start
		================================================== -->
<section id="event-gallery-section" class="event-gallery-section sec-ptb-100 clearfix">
    <div class="container">

        <div class="button-group filters-button-group mb-30">
            <button class="button is-checked" data-filter="*">
                <i class="fas fa-star"></i>
                <strong>all</strong> gallery
            </button>
            <!--<button class="button" data-filter=".video-gallery">-->
            <!--    <i class="fas fa-play-circle"></i>-->
            <!--    <strong>video</strong> gallery-->
            <!--</button>-->
            <!--<button class="button" data-filter=".photo-gallery">-->
            <!--    <i class="far fa-image"></i>-->
            <!--    <strong>photo</strong> gallery-->
            <!--</button>-->
        </div>

        <div class="grid zoom-gallery clearfix mb-80">
            @foreach ($item as $gallery)
            <div class="grid-item photo-gallery p-1" data-category="photo-gallery">
                <a class="popup-link" href="{{ asset('GalleryImages/' . $gallery->image) }}">
                    <img src="{{ asset('GalleryImages/' . $gallery->image) }}" alt="Image_not_found" style="width:800px; height:300px">
                </a>
                <!--<div class="item-content">-->
                <!--    <h3>{{ $gallery->type }}</h3>-->
                <!--    <span>{{ $gallery->event }}</span>-->
                <!--</div>-->
            </div>
            @endforeach


            </div>

    </div>
</section>
<!-- event-gallery-section - end
		================================================== -->
@endsection
@section('jscontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#gallery').addClass("active");
    });

</script>
@endsection --}}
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
    .video-box iframe {
        width: 100%;
        height: 300px;
        border: none;
    }
</style>
@endsection

@section('content')

<!-- breadcrumb-section -->
<section id="breadcrumb-section" class="breadcrumb-section clearfix">
    <div class="jarallax" style="background-image: url(assets/images/breadcrumb/0.breadcrumb-bg.jpg);">
        <div class="overlay-black">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-12 col-sm-12">

                        <div class="breadcrumb-title text-center mb-50">
                            <span class="sub-title">Your Story Our Creativity</span>
                            <h2 class="big-title" style="text-transform: lowercase;">
                                superior Events <strong style="text-transform: uppercase;">gallery</strong>
                            </h2>
                        </div>

                        <div class="breadcrumb-list">
                            <ul>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('index_main') }}" class="breadcrumb-link">Home</a>
                                </li>
                                <li class="breadcrumb-item active">superior gallery</li>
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

        <!-- FILTER TABS -->
        <div class="button-group filters-button-group mb-30">
            <button class="button is-checked" data-filter="*">
                <i class="fas fa-star"></i> <strong>All</strong> gallery
            </button>

            <button class="button" data-filter=".photo-gallery">
                <i class="far fa-image"></i> <strong>Image</strong> gallery
            </button>

            <button class="button" data-filter=".video-gallery">
                <i class="fas fa-play-circle"></i> <strong>Video</strong> gallery
            </button>
        </div>

        <!-- GALLERY GRID -->
        <div class="grid zoom-gallery clearfix mb-80">

            {{-- IMAGE GALLERY --}}
            @foreach ($image_gallery as $gallery)
            <div class="grid-item photo-gallery p-1">
                <a class="popup-link" href="{{ asset('GalleryImages/' . $gallery->image) }}">
                    <img src="{{ asset('GalleryImages/' . $gallery->image) }}"
                         alt="Image_not_found"
                         style="width:100%; height:300px; object-fit:cover;">
                </a>
            </div>
            @endforeach

            {{-- VIDEO GALLERY --}}
            @foreach ($video_gallery as $video)
            <div class="grid-item video-gallery p-1">
                <div class="video-box">
                    {!! $video->iframe !!}
                </div>
            </div>
            @endforeach

        </div>

    </div>
</section>

@endsection

@section('jscontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>

<script>
$(document).ready(function () {

    $('#gallery').addClass("active");

    var $grid = $('.grid').isotope({
        itemSelector: '.grid-item',
        layoutMode: 'fitRows'
    });

    $('.filters-button-group').on('click', 'button', function () {
        var filterValue = $(this).attr('data-filter');
        $grid.isotope({ filter: filterValue });

        $('.filters-button-group button').removeClass("is-checked");
        $(this).addClass("is-checked");
    });

});
</script>
@endsection

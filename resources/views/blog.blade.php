@extends('index-main')
@section('csscontent')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    #header-1 {
        display: none;
    }

    @media only screen and (min-width: 990px){
        #breadcrumb-section{
            margin-top: 130px;
        }
    }
    
</style>
{{-- <style>
    *,
    *::after,
    *::before {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
        outline: none;
    }

    #header-1 {
        display: none;
    }

    @media only screen and (min-width: 990px) {
        #breadcrumb-section {
            margin-top: 130px;
        }
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background-color: #e8e8e8;
    }

    .container {
        max-width: 80%;
        margin: 0 auto;
    }

    h1 {
        text-align: center;
        margin: 20px 0;
        color: #363636;
        font-size: 40px;
    }

    .inner-wrapper {
        display: flex;
        flex-wrap: wrap;
        width: 100%;
    }

    .card {
        flex-basis: 33.33333%;
        padding: 15px;
    }

    .inner-card {
        /* background-color: #fff; */
        padding: 15px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .1)
    }

    .img-wrapper {
        width: 100%;
        height: 250px;
        margin-bottom: 10px;
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .content {
        margin-bottom: 20px;
    }

    .content h1 {
        font-weight: 900;
        font-size: 16px;
        margin-bottom: 10px;
        color: #444;
    }

    .content p {
        font-size: 14px;
        line-height: 1.5;
        color: #555;
    }

    .btn-wrapper {
        display: block;
        text-align: center;
    }

    .view-btn {
        width: 70%;
        height: 40px;
        border: none;
        background-color: steelblue;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
    }

    .view-btn:hover {
        box-shadow: 0 3px 6px rgba(0, 0, 0, .4);
    }

    .light-box {
        position: fixed;
        left: 0;
        top: 0;
        background-color: rgba(0, 0, 0, .6);
        width: 100%;
        height: 100vh;
        z-index: 99;
        opacity: 0;
        visibility: hidden;
        transition: all 200ms ease-out;
    }

    .box {
        width: 600px;
        height: 400px;
        background-color: #fff;
        transform: scale(0);
        transition: all 200ms ease-in-out;
        padding: 10px;
        box-shadow: 0 3px 9px rgba(0, 0, 0, .1);
        position: relative;
    }

    .box-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 100vh;
        padding: 15px;
    }

    .box .light-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .box .close-btn {
        position: absolute;
        z-index: 100;
        font-size: 30px;
        color: #ccc;
        left: 100%;
        top: 0;
        border: 2px solid #ccc;
        border-radius: 50%;
        display: block;
        width: 40px;
        height: 40px;
        text-align: center;
        line-height: 35px;
        margin-left: 10px;
        cursor: pointer;
        transition: all 200ms linear;
    }

    /* Effect */
    .effect .light-box {
        opacity: 1;
        visibility: visible;
    }

    .effect .light-box .box {
        transform: scale(1);
    }

    @media (max-width: 780px) {
        .card {
            flex-basis: 50%;
        }

        .title {
            font-size: 30px;
        }
    }

    @media (max-width: 500px) {
        .card {
            flex-basis: 5100%;
        }

        .box .close-btn {
            margin-left: 0;
            left: 80%;
            top: -12%;
        }
    }

    .credit {
        font-size: 14px;
    }

</style> --}}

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
                            <span class="sub-title">event blogs</span>
                            <h2 class="big-title" style="text-transform: lowercase;">superior Events <strong style="text-transform: uppercase;">blogs</strong></h2>
                        </div>
                        <!-- breadcrumb-title - end -->

                        <!-- breadcrumb-list - start -->
                        <div class="breadcrumb-list">
                            <ul>
                                <li class="breadcrumb-item"><a href="/" class="breadcrumb-link">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">superior blogs</li>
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



		<!-- blog-section - start
			================================================== -->
			<section id="blog-section" class="blog-section sec-ptb-100 clearfix">
				<div class="container">
					<div class="row">

						<div class="col-lg-8 col-md-12 col-sm-12">
							<!-- blog-wrapper - start -->
							<div class="blog-wrapper">
								<div class="layout-btn-group">
									<!-- <h3 class="float-left">change layout</h3> -->
									<ul class="nav blog-layout-menubar float-right">
										<li>
											<a class="active" data-toggle="tab" href="#grid-layout"><i class="fas fa-th"></i></a>
										</li>
										<li>
											<a data-toggle="tab" href="#list-layout"><i class="fas fa-th-list"></i></a>
										</li>
										<li>
											<a data-toggle="tab" href="#big-layout"><i class="fas fa-square"></i></a>
										</li>
									</ul>
								</div>

								<div class="tab-content">
									<!-- grid-layout - start -->
									<div id="grid-layout" class="tab-pane fade in active show">
										<div class="row">

											<!-- blog-grid-item - start -->
											
											@foreach ($data as $blog)
											<div class="col-lg-6 col-md-6 col-sm-12">
												<div class="blog-grid-item">

													<div class="event-date">
														26 may 2018 - 4.00 PM
													</div>

													<div class="blog-image">
														<img src="{{asset ('BlogImages/' . $blog->image)}}" alt="Image_not_found">
														<a href="#!" class="plus-effect"></a>
													</div>

													<div class="blog-content">
														<a href="#!" class="tag">
														    <?php
														        $tag = json_decode($blog->tags);
														    ?>
															<i class="fas fa-bookmark"></i>
															{{$tag[0] }}
														</a>
														<h4 class="blog-title">{!! $blog->title !!}</h4>
														<p class="mb-15">
														{!! $blog->short_description !!}
														</p>
														<a href="{{ route('blog-details') }}" class="tickets-details-btn">
															Read More
														</a>
													</div>

												</div>
											</div>
											@endforeach
											

										</div>
									</div>
									<!-- grid-layout - end -->

									<!-- list-layout - start -->
									<div id="list-layout" class="tab-pane fade">

										<!-- blog-list-item - start -->
											@foreach ($data as $blog)
										<div class="blog-list-item clearfix">

											<div class="blog-image float-left">
												<img src="{{asset ('BlogImages/' . $blog->image)}}" alt="Image_not_found">
												<a href="#!" class="plus-effect"></a>
												<div class="event-date">
													26 may 2018 - 4.00 PM
												</div>
											</div>

											<div class="blog-content float-right">
												<a href="#!" class="tag">
												 <?php
														        $tag = json_decode($blog->tags);
														    ?>
															<i class="fas fa-bookmark"></i>
															{{$tag[0] }}
												</a>
												<h4 class="blog-title">{!! $blog->title !!}</h4>
												<p class="mb-15">
													{!! $blog->short_description !!}
												</p>
											</div>

										</div>
											@endforeach

									</div>
									<!-- list-layout - end -->

									<!-- big-layout - start -->
									<div id="big-layout" class="tab-pane fade">

										<!-- blog-big-item - start -->
										
									@foreach ($data as $blog)
										<div class="blog-big-item clearfix">

											<div class="blog-image">
												<img src="{{asset ('BlogImages/' . $blog->image)}}" alt="Image_not_found">
												<a href="#!" class="plus-effect"></a>
												<div class="event-date">
													26 may 2018 - 4.00 PM
												</div>
											</div>

											<div class="blog-content">
												<a href="#!" class="tag">
												<?php
														        $tag = json_decode($blog->tags);
														    ?>
															<i class="fas fa-bookmark"></i>
															{{$tag[0] }}
												</a>
												<h4 class="blog-title">{!! $blog->title !!}</h4>
												<p class="mb-15">
													{!! $blog->short_description !!}
												</p>
											</div>
										</div>
									@endforeach
									</div>
									<!-- big-layout - end -->

								</div>
							</div>
							<!-- blog-wrapper - end -->
						</div>

						<!-- sidebar-section - start -->
						<div class="col-lg-4 col-md-12 col-sm-12">
							<div class="sidebar-section">

								
								

								<!-- faq-wrapper - start -->
								<div class="faq-wrapper mb-30">

									<!-- section-title - start -->
									<div class="section-title mb-30">
										<h2 class="big-title">Recent <strong>Post</strong></h2>
									</div>
									<!-- section-title - end -->

									<div id="faq-accordion" class="faq-accordion">
										<div class="card">
											<div class="card-header" id="headingone">
												<button class="btn btn-link" data-toggle="collapse" data-target="#collapseone" aria-expanded="true" aria-controls="collapseone">
													Booking Timeframe?
												</button>
											</div>

											<div id="collapseone" class="collapse show" aria-labelledby="headingone" data-parent="#faq-accordion">
												<div class="card-body">
												We recommend booking our services as early as possible to secure your desired date and ensure ample time for planning and preparation. However, we understand that every event is unique, so we're flexible and will do our best to accommodate last-minute requests whenever possible.
												</div>
												
											</div>
										</div>
										<div class="card">
											<div class="card-header" id="headingtwo">
												<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="false" aria-controls="collapsetwo">
												Event Specialization?

												</button>
											</div>
											<div id="collapsetwo" class="collapse" aria-labelledby="headingtwo" data-parent="#faq-accordion">
												<div class="card-body">
													We specialize in planning a wide range of events, including weddings, corporate gatherings, conferences, product launches, charity events, and private parties. Our experienced team has the expertise and resources to bring your vision to life, no matter the size or scope of your event.
												</div>
											
											</div>
										</div>
										<div class="card">
											<div class="card-header" id="headingthree">
												<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsethree" aria-expanded="false" aria-controls="collapsethree">
												Can you work with my budget?

												</button>
											</div>
											<div id="collapsethree" class="collapse" aria-labelledby="headingthree" data-parent="#faq-accordion">
												<div class="card-body">
												Absolutely! We understand that every client has a unique budget, and we're committed to delivering exceptional service while staying within your financial parameters. Our team will work closely with you to tailor our services to fit your budget and ensure that you get the most value for your investment.

												</div>
												
											</div>
										</div>
										<div class="card">
											<div class="card-header" id="headingfour">
												<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                             Vendor Coordination?

												</button>
											</div>
											<div id="collapsefour" class="collapse" aria-labelledby="headingfour" data-parent="#faq-accordion">
												<div class="card-body">
												We have established relationships with a network of trusted vendors, including caterers, florists, entertainers, photographers, and more. We're happy to provide recommendations based on your event needs and preferences, or we can work with vendors of your choice to ensure seamless coordination on the day of your event.
												</div>
												
											</div>
										</div>
										<div class="card">
											<div class="card-header" id="headingfive">
												<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
												Client Involvement?
												</button>
											</div>
											<div id="collapsefive" class="collapse" aria-labelledby="headingfive" data-parent="#faq-accordion">
												<div class="card-body">
												Our goal is to make the planning process as stress-free and enjoyable as possible for you. While we value your input and collaboration, we understand that you have busy schedules and other priorities. You can be as involved as you'd like in the planning process, and we'll handle all the details to bring your vision to life while keeping you informed every step of the way.
												</div>
											
											</div>
										</div>
									</div>

								</div>
								<!-- faq-wrapper - end -->

								<!-- spacial-event-wrapper - start -->
								<div class="spacial-event-wrapper text-center" style="background-image: url(assets/images/event/helloo.png);">
									<div class="overlay-black">
										<!--<p class="sub-title white-color mb-30">26 DECEMBER 2018</p>-->
										<h2 class="title-large white-color mb-30">
											WEDDING
											<strong class="yellow-color">CEREMONY</strong>
										</h2>
										<a href="{{asset('contact')}}" class="custom-btn">Contact Us</a>
									</div>
								</div>
								<!-- spacial-event-wrapper - end -->

							</div>
						</div>
						<!-- sidebar-section - end -->

					</div>
				</div>
			</section>
		<!-- blog-section - end
			================================================== -->

@endsection
@section('jscontent')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- <script>
    let lightImg = document.querySelector(".light-img");
    let viewBtn = document.querySelectorAll(".view-btn");

    viewBtn.forEach(el => {
        el.addEventListener("click", () => {
            document.body.classList.add("effect");
            let imgSrc = el.getAttribute("data-src");
            lightImg.src = imgSrc;
        });
    });

    window.addEventListener("click", event => {
        if (event.target.className == "box-wrapper" || event.target.className == "close-btn") {
            document.body.classList.remove("effect");
        }
    })

</script> --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#blog').addClass("active");
    });

</script>
<script>
 document.addEventListener("DOMContentLoaded", function() {
    var cardHeaders = document.querySelectorAll(".card-header");
    cardHeaders.forEach(function(cardHeader) {
        var button = cardHeader.querySelector("button");
        var buttonHeight = button.clientHeight;
        cardHeader.style.maxHeight = buttonHeight + "px";
    });
});

</script>
<script>
    window.addEventListener('load', function() {
    // Select all blog grid items
    var blogItems = document.querySelectorAll('.blog-grid-item');

    // Function to adjust height of items in each row
    function adjustRowHeight() {
        // Reset height for all items
        blogItems.forEach(function(item) {
            item.style.height = 'auto';
        });

        // Get heights of items in each row
        var rowTops = [];
        var currentTop = null;
        var rowItems = [];
        blogItems.forEach(function(item) {
            var itemTop = item.getBoundingClientRect().top;
            if (itemTop !== currentTop) {
                // New row
                if (rowItems.length > 0) {
                    rowTops.push({
                        top: currentTop,
                        items: rowItems
                    });
                }
                currentTop = itemTop;
                rowItems = [];
            }
            rowItems.push(item);
        });

        // Adjust height of items in each row to match tallest item
        rowTops.forEach(function(row) {
            var maxHeight = 0;
            row.items.forEach(function(item) {
                var itemHeight = item.offsetHeight;
                if (itemHeight > maxHeight) {
                    maxHeight = itemHeight;
                }
            });
            row.items.forEach(function(item) {
                item.style.height = maxHeight + 'px';
            });
        });
    }

    // Adjust row heights on window resize
    window.addEventListener('resize', function() {
        adjustRowHeight();
    });

    // Initial adjustment
    adjustRowHeight();
});

</script>
@endsection

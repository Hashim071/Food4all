@extends('layouts.landingpage_layout')
@section('content')
    <main class="main-content">

        <!--== Start Hero Area Wrapper ==-->
        <section class="home-slider-area slider-default">
            <div class="home-slider-content">
                <!-- Start Slide Item -->
                <div class="home-slider-item">
                    <div class="slider-content-area">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6 col-lg-6 col-xl-7">
                                    <div class="content" data-aos="fade-right" data-aos-duration="1000">
                                        <div class="subtitle-content">
                                            <img src="{{ asset('assets/img/icons/1.png') }}" alt="Food4All" />
                                            <h6>Fight Hunger Together.</h6>
                                        </div>
                                        <div class="tittle-wrp">
                                            <h2>Join Hands to <span>Reduce</span> Food Waste and Feed the Hungry.</h2>
                                        </div>

                                        <div class="btn-wrp">
                                            <a href="{{ url('causes.html') }}"
                                                class="btn-theme btn-gradient btn-slide btn-style">
                                                All Causes
                                                <img class="icon icon-img"
                                                    src="{{ asset('assets/img/icons/arrow-line-right2.png') }}"
                                                    alt="Icon" />
                                            </a>
                                            <a href="#" class="btn-theme btn-border btn-black btn-style">
                                                Donate Now
                                                <img class="icon icon-img"
                                                    src="{{ asset('assets/img/icons/arrow-right-line-dark.png') }}"
                                                    alt="Icon" />
                                            </a>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-5 offset-md-1 col-lg-5 offset-lg-1 col-xl-5 offset-xl-0">
                                    <div class="layer-style">
                                        <div class="thumb scene">
                                            <span class="scene-layer" data-depth="0.20">
                                                <img src="https://givest-react.pages.dev/static/f75ba4400a36d2f9aace675062128ba8/f15fd/1.webp"
                                                    alt="Image-Givest" />

                                            </span>

                                        </div>
                                        <div class="shape-style1 scene">
                                            <span class="scene-layer" data-depth="0.30">
                                                <img src="assets/img/shape/1.png" alt="Image-Givest">
                                            </span>
                                        </div>
                                        <div class="donate-circle-wrp">
                                            <div class="pie-chart-circle" data-size="255" data-line-width="8"
                                                data-line-cap="butt" data-track-color="#ffffff54" data-bar-color="#fff"
                                                data-percent="68"></div>
                                            <div class="donate-content">
                                                <div class="raised-amount">$865M</div>
                                                <img class="line-shape-img" src="assets/img/shape/line-s2.png"
                                                    alt="Image-Givest">
                                                <h5 class="donate-title">Total Raised</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="slider-shape">
                            <div class="shape-style1">
                                <img class="shape-img1" src="assets/img/shape/map1.png" alt="Image-Givest">
                            </div>
                            <div class="shape-style2">
                                <img class="shape-img2" src="assets/img/shape/map2.png" alt="Image-Givest">
                            </div>
                            <div class="shape-style3">
                                <img class="shape-img3" src="assets/img/shape/banner-line1.png" alt="Image-Givest">
                            </div>
                            <div class="shape-style4">
                                <img class="shape-img3" src="assets/img/shape/banner-line2.png" alt="Image-Givest">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Slide Item -->
            </div>
        </section>
        <!--== End Hero Area Wrapper ==-->

        <!--== Start Service Area ==-->
        <section class="service-area service-default-area">
            <div class="container">
                <div class="row icon-box-style1" data-aos="fade-up" data-aos-duration="1000">

                    <!-- First box full width row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="icon-box-item item-one mb-md-30">
                                <!-- First box content -->
                                <div class="icon-box-top">
                                    <div class="icon-box">
                                        <img class="icon-img" src="assets/img/icons/s1.png" alt="Food Donation Icon">
                                    </div>
                                    <h4 class="title">Food Donation</h4>
                                </div>
                                <div class="content">
                                    <div class="separator-line">
                                        <img src="assets/img/shape/line-s1.png" alt="Food4All Divider">
                                    </div>
                                    <p>Connecting surplus food from donors to those in need, reducing waste and fighting
                                        hunger
                                        across communities.</p>
                                    <a href="causes-details.html" class="btn-theme btn-white btn-border btn-size-md">View
                                        Details
                                        <img class="icon icon-img" src="assets/img/icons/arrow-line-right.png"
                                            alt="Icon">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Second and third box side by side row -->
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="icon-box-item item-two mb-md-30">
                                <div class="icon-box-top">
                                    <div class="icon-box">
                                        <img class="icon-img" src="assets/img/icons/s2.png" alt="Healthy Food Icon">
                                    </div>
                                    <h4 class="title">Safe & Healthy Food</h4>
                                </div>
                                <div class="content">
                                    <div class="separator-line">
                                        <img src="assets/img/shape/line-s1.png" alt="Food4All Divider">
                                    </div>
                                    <p>Ensuring that all donated food is fresh, safe, and nutritious, so those in need
                                        receive
                                        quality meals.</p>
                                    <a href="causes-details.html" class="btn-theme btn-white btn-border btn-size-md">View
                                        Details
                                        <img class="icon icon-img" src="assets/img/icons/arrow-line-right.png"
                                            alt="Icon">
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="icon-box-item item-three">
                                <!-- Third box content -->
                                <div class="icon-box-top">
                                    <div class="icon-box">
                                        <img class="icon-img" src="assets/img/icons/s3.png" alt="Food Rescue Icon">
                                    </div>
                                    <h4 class="title">Food Rescue & Distribution</h4>
                                </div>
                                <div class="content">
                                    <div class="separator-line">
                                        <img src="assets/img/shape/line-s1.png" alt="Food4All Divider">
                                    </div>
                                    <p>Efficiently rescuing surplus food and distributing it to NGOs and individuals in need
                                        to
                                        reduce hunger.</p>
                                    <a href="causes-details.html" class="btn-theme btn-white btn-border btn-size-md">View
                                        Details
                                        <img class="icon icon-img" src="assets/img/icons/arrow-line-right.png"
                                            alt="Icon">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>
        <!--== End Service Area ==-->


        <!--== Start About Area ==-->
        <section class="about-area about-default-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="section-title position-relative z-index-1" data-aos="fade-up"
                            data-aos-duration="1000">
                            <h5 class="subtitle line-theme-color">About Us.</h5>
                            <h2 class="title"><span>Food4All</span> is a Platform Fighting Food Waste and Hunger.</h2>
                        </div>
                    </div>
                </div>

                @php
                    $hasCampaign = isset($campaigns) && $campaigns->isNotEmpty();
                    $c = $hasCampaign ? $campaigns->first() : null;

                    $imgSrc =
                        $hasCampaign && $c->image
                            ? asset($c->image) // ✅ direct assets path
                            : asset('assets/images/default.jpg'); // ✅ fallback
                @endphp


                <div class="row">
                    <!-- Left Images (same layout/classes as before, just using campaign image + smaller height) -->
                    <div class="col-lg-6 col-xl-7">
                        <div class="layer-style" data-aos="fade-up" data-aos-duration="1100">
                            <div class="thumb">
                                <div class="row m-0">
                                    <div class="col-12 p-0 tilt-animation">
                                        <img src="{{ asset($imgSrc) }}" alt="{{ $c->title ?? 'Food4All' }}"
                                            style="width:100%; height:300px; object-fit:cover; border-radius:12px;">

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Content (same wrapper; replaced paragraphs with campaign fields) -->
                    <div class="col-lg-6 col-xl-5">
                        <div class="about-content" data-aos="fade-up" data-aos-duration="1100">
                            @if (!$hasCampaign)
                                <div class="alert alert-warning">No campaigns available right now.</div>
                            @else
                                <h3 class="fw-bold mb-3">{{ $c->title }}</h3>

                                <p class="mb-2">
                                    <strong>Meal:</strong>
                                    <span class="text-capitalize">{{ $c->meal_type }}</span>
                                </p>

                                <p class="mb-2">
                                    <strong>Date:</strong>
                                    {{ \Carbon\Carbon::parse($c->serve_date)->format('F d, Y') }}
                                </p>

                                <p class="mb-2">
                                    <strong>Time Window:</strong>
                                    {{ \Carbon\Carbon::parse($c->start_time)->format('h:i A') }}
                                    –
                                    {{ \Carbon\Carbon::parse($c->end_time)->format('h:i A') }}
                                </p>

                                <p class="mb-2">
                                    <strong>Category:</strong>
                                    {{ $c->category->name ?? '—' }}
                                </p>

                                <p class="mb-3">
                                    <strong>Amount:</strong>
                                    ₨ {{ number_format((float) $c->amount, 2) }}
                                </p>

                                <a href="{{ route('donations.createForCampaign', $c->id) }}"
                                    class="btn-theme btn-gradient btn-slide">
                                    Donate Now
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--== End About Area ==-->


        <!--== Start Causes Area ==-->
        <section class="causes-area causes-default-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 m-auto">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                            <h5 class="subtitle line-theme-color">Our Mission</h5>
                            <h2 class="title title-style">
                                Donate to Fight Hunger. Causes Supported by Food4All
                                <img class="img-shape" src="{{ asset('assets/img/shape/3.png') }}" alt="Food4All" />
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="row" data-aos="fade-up" data-aos-duration="1000">
                    @foreach ($campaigns as $c)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="causes-item h-100">
                                <div class="thumb">
                                    @if ($c->image)
                                        <img src="{{ asset($c->image) }}" alt="{{ $c->title }}"
                                            style="width:100%; height:220px; object-fit:cover;">
                                    @else
                                        <img src="{{ asset('assets/img/default-campaign.jpg') }}" alt="Food4All"
                                            style="width:100%; height:220px; object-fit:cover;">
                                    @endif

                                </div>
                                <div class="content">
                                    <ul class="donate-info">
                                        <li class="info-item">
                                            <span class="info-title">Goal:</span>
                                            <span class="amount">₨ {{ number_format($c->amount, 2) }}</span>
                                        </li>
                                        <li class="info-item">
                                            <span class="info-title">Meal Type:</span>
                                            <span class="amount text-capitalize">{{ $c->meal_type }}</span>
                                        </li>
                                        <li class="info-item">
                                            <span class="info-title">Date:</span>
                                            <span
                                                class="amount">{{ \Carbon\Carbon::parse($c->serve_date)->format('d M Y') }}</span>
                                        </li>
                                    </ul>
                                    <h4 class="title">
                                        <a href="">{{ $c->title }}</a>
                                    </h4>
                                    <p>{{ Str::limit($c->description, 100) }}</p>
                                </div>

                                <div class="causes-footer">
                                    <div class="admin">
                                        <h5>
                                            <a href="#">
                                                <span class="icon-img">
                                                    <img src="{{ asset('assets/img/icons/admin1.png') }}"
                                                        alt="Icon" />
                                                </span>
                                                Food4All NGO
                                            </a>
                                        </h5>
                                    </div>
                                    <a class="btn-theme btn-border-gradient gray-border btn-size-md"
                                        href="{{ route('donations.createForCampaign', $c->id) }}">
                                        <span>
                                            Donate Now
                                            <img class="icon icon-img"
                                                src="{{ asset('assets/img/icons/arrow-line-right-gradient.png') }}"
                                                alt="Icon" />
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--== End Causes Area ==-->


        <!--== Start Donate Area ==-->
        {{-- <section class="donate-area donate-default-area bgcolor-theme3">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-xxl-7">
                        <div class="content" data-aos="fade-up" data-aos-duration="1000">
                            <div class="section-title">
                                <h5 class="subtitle line-theme-color mb-7">Make A Donation</h5>
                                <h2 class="title title-style text-white">
                                    Help Us Fight Hunger and Reduce Food Waste
                                    <img class="img-shape" src="assets/img/shape/3.png" alt="Food4All">
                                </h2>

                            </div>
                            <div class="donate-form">
                                <form action="#">
                                    <div class="amount-info">
                                        <div class="donate-amount">$20</div>
                                        <div class="donate-amount">$50</div>
                                        <div class="donate-amount">$200</div>
                                        <div class="donate-amount donate-custom-amount">
                                            <input class="form-control" type="text" placeholder="Custom">
                                        </div>
                                    </div>
                                    <div class="btn-wrp">
                                        <a href="#/" class="btn-theme btn-gradient btn-slide">Donate Now <img
                                                class="icon icon-img" src="assets/img/icons/arrow-line-right2.png"
                                                alt="Icon"></a>
                                        <a href="#/" class="btn-theme btn-gradient btn-border">Join Events
                                            <img class="icon icon-img"
                                                src="assets/img/icons/arrow-line-right2-gradient.png" alt="Icon"></a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-xxl-4 offset-xxl-1">
                        <div class="donners-content">
                            <div class="thumb-bg-layer" data-aos="fade-left" data-aos-duration="1000"
                                data-bg-img="{{ asset('assets/img/photos/bg-donate1.jpg') }}"></div>

                            <div class="donners-info" data-aos="fade-up" data-aos-duration="1000">
                                <h3>Our Generous Donors</h3>
                                <p>Thanks to our donors who help reduce food waste and fight hunger every day.</p>
                                <div class="donners-item">
                                    <div class="donner-item">
                                        <img src="https://givest-react.pages.dev/static/e6eb506619245ce1d5153a1d23719311/61ca6/donner1.webp"
                                            alt="Image-Givest">
                                    </div>
                                    <div class="donner-item">
                                        <img src="https://givest-react.pages.dev/static/5333f300de3a8cafe7fb27e4d937be83/61ca6/donner2.webp"
                                            alt="Image-Givest">
                                    </div>
                                    <div class="donner-item">
                                        <img src="https://givest-react.pages.dev/static/9b14a003f67a1a22dc052c06ca4313d5/61ca6/donner3.webp"
                                            alt="Image-Givest">
                                    </div>
                                    <div class="donner-item donner-number">+286</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <!--== End Donate Area ==-->

        <!--== Start Funfact Area ==-->
        <section class="funfact-area funfact-default-area">
            <div class="container">
                <div class="row row-gutter-0 funfact-items-style1" data-aos="fade-up" data-aos-duration="1000">
                </div>
            </div>
        </section>
        <!--== End Funfact Area ==-->

        <!--== Start Events Area ==-->
        <section class="events-area events-default-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                            <h5 class="subtitle line-theme-color mb-7">Recent Events</h5>
                            <h2 class="title title-style">
                                Join the Latest Food Donation Drives by Food4All
                                <img class="img-shape" src="assets/img/shape/3.png" alt="Food4All">
                            </h2>

                        </div>
                        <div class="events-content events-list" data-aos="fade-up" data-aos-duration="1000">
                            <div class="event-item">
                                <div class="thumb">
                                    <img class="thumb-img"
                                        src="https://givest-react.pages.dev/static/65e413f76060eb166cd4c4e9b33c0c4c/c9dbf/d1.webp"
                                        alt="Image-Givest">
                                    <a href="event-details.html" class="btn-theme btn-gradient btn-size-sm">Join
                                        Now <img class="icon icon-img" src="assets/img/icons/arrow-line-right.png"
                                            alt="Icon"></a>
                                </div>
                                <div class="content">
                                    <div class="event-info">15 January 2025 // <span>Food Donation Drive</span></div>
                                    <h4 class="event-name"><a href="event-details.html">Community Food Distribution in
                                            Islamabad.</a></h4>
                                </div>

                            </div>
                            <div class="event-item">
                                <div class="thumb">
                                    <img class="thumb-img"
                                        src="https://givest-react.pages.dev/static/169cd41bcc994ca070614667b94518d0/c9dbf/d2.webp"
                                        alt="Image-Givest">
                                    <a href="event-details.html" class="btn-theme btn-gradient btn-size-sm">Join
                                        Now <img class="icon icon-img" src="assets/img/icons/arrow-line-right.png"
                                            alt="Icon"></a>
                                </div>
                                <div class="content">
                                    <div class="event-info">15 January 2025 // <span>Food Relief</span></div>
                                    <h4 class="event-name"><a href="event-details.html">Food Distribution Drive for
                                            Vulnerable Communities</a></h4>
                                </div>

                            </div>
                            <div class="event-item">
                                <div class="thumb">
                                    <img class="thumb-img"
                                        src="https://givest-react.pages.dev/static/3e3cc2a1ba47a0a2333ce633f71dccd7/c9dbf/d3.webp"
                                        alt="Image-Givest">
                                    <a href="event-details.html" class="btn-theme btn-gradient btn-size-sm">Join
                                        Now <img class="icon icon-img" src="assets/img/icons/arrow-line-right.png"
                                            alt="Icon"></a>
                                </div>
                                <div class="content">
                                    <div class="event-info">15 January 2025 // <span>Food Donation</span></div>
                                    <h4 class="event-name"><a href="event-details.html">Community Food Drive to Fight
                                            Hunger</a></h4>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-8 offset-2 col-sm-8 offset-sm-2 col-md-8 offset-md-2 col-lg-4 offset-lg-0">
                        <div class="layer-style" data-aos="fade-left" data-aos-duration="1000">
                            <div class="thumb tilt-animation">
                                <img src="https://givest-react.pages.dev/static/295812a55ceec8b6282d68b1c431cf46/8161f/event1.webp"
                                    alt="Image-Givest">
                                <div class="play-video-btn">
                                    <a class="btn-play play-video-popup wave-btn"
                                        href="https://player.vimeo.com/video/174392490?dnt=1&amp;app_id=122963"><span></span><span></span><span></span>
                                        <div class="icon"><img src="assets/img/icons/play.png" alt="Icon">
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="shape-style1">
                                <img src="assets/img/shape/line1.png" alt="Image-Givest">
                            </div>
                            <div class="shape-style2">
                                <img src="assets/img/shape/line2.png" alt="Image-Givest">
                            </div>
                            <div class="shape-style3">
                                <img src="assets/img/shape/line3.png" alt="Image-Givest">
                            </div>
                            <div class="shape-style4">
                                <img src="assets/img/shape/line4.png" alt="Image-Givest">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--== End Events Area ==-->

        <!--== Start Testimonial Area ==-->
        <section class="testimonial-area testimonial-default-area bgcolor-theme3">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-4 col-xl-5">
                        <div class="title-wrp" data-aos="fade-right" data-aos-duration="1000">
                            <div class="section-title">
                                <h5 class="subtitle line-white-color text-white mb-7">Recent Events</h5>
                                <h2 class="title title-style text-white">What People Say About Food4All. <img
                                        class="img-shape" src="assets/img/shape/3.png" alt="Image-Givest"></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-7 col-xl-6">
                        <div class="testimonial-content" data-aos="fade-up" data-aos-duration="1000">
                            <div class="testimonial-slider-content">
                                <div class="swiper-container testimonial-slider-container">
                                    <div class="swiper-wrapper testimonial-slider">
                                        <div class="swiper-slide testimonial-single">
                                            <div class="client-thumb-wrp">
                                                <div class="client-thumb">
                                                    <img src="https://givest-react.pages.dev/static/e557fb541a16cde29c4eb822e41a9cce/f6a08/1.webp"
                                                        alt="Image-Givest">
                                                </div>
                                                <div class="quote-icon">“</div>
                                            </div>
                                            <div class="client-content">
                                                <p>Food4All has truly made a difference by connecting surplus food with
                                                    those in need. It’s rewarding to see the community come together to
                                                    fight hunger.</p>
                                            </div>
                                            <div class="client-info">
                                                <img class="shape-line-img" src="assets/img/shape/line-t1.png"
                                                    alt="Food4All">
                                                <h4 class="name">Harvey Harrington</h4>
                                                <h6 class="designation">Senior Volunteer</h6>
                                            </div>

                                        </div>
                                        <div class="swiper-slide testimonial-single">
                                            <div class="client-thumb-wrp">
                                                <div class="client-thumb">
                                                    <img src="assets/img/testimonial/2.png" alt="Image-Givest">
                                                </div>
                                                <div class="quote-icon">“</div>
                                            </div>
                                            <div class="client-content">
                                                <p>Volunteering with Food4All has been a fulfilling experience. Seeing the
                                                    positive impact on families struggling with food insecurity motivates me
                                                    every day.</p>
                                            </div>
                                            <div class="client-info">
                                                <img class="shape-line-img" src="assets/img/shape/line-t1.png"
                                                    alt="Food4All">
                                                <h4 class="name">Julia Steve</h4>
                                                <h6 class="designation">Senior Volunteer</h6>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Add Arrows -->
                                    <div class="navigation-wrp">
                                        <div class="swiper-button-prev"><img class="icon-img"
                                                src="assets/img/icons/test-arrow-left.png" alt="Image-Icon"></div>
                                        <div class="swiper-button-next"><img class="icon-img"
                                                src="assets/img/icons/test-arrow-right.png" alt="Image-Icon">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--== End Testimonial Area ==-->



        <!--== Start Brand Logo Area ==-->
        <section class="brand-logo-area brand-logo-default-area">
            <div class="container">
                <div class="row" data-aos="fade-up" data-aos-duration="1000">
                    <div class="col-sm-8 offset-sm-2 col-md-8 offset-md-2 col-lg-4 offset-lg-0 col-xl-4">
                        <div class="section-title text-center text-lg-start">
                            <h2 class="title title-style mt-xl-30">Our Current Sponsors. <img class="img-shape"
                                    src="assets/img/shape/3.png" alt="Image-Givest"></h2>
                        </div>
                    </div>
                    <div class="col-lg-8 col-xl-7 offset-xl-1">
                        <div class="brand-logo-content">
                            <div class="row row-cols-3 row-cols-sm-5">
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/76ec6e549e83704d6fd0e140d1baf761/a1422/1.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/78b9426d07fef5d8997a6b300d02198b/18f0e/2.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/1aa013ede8816c299e03ab57927a351d/7d965/3.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/5360a8db1dd0235ab858ca058848903b/50ea3/4.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/d372dcb4fda14da46f5afaf5aa34761f/bac72/5.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/a700f0a01a82e5ae79cf65a5a5125ac4/98a84/6.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/5eff2b2e86cc19740522950d63180b77/4a70d/7.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/7a3b0e636f49920d722a7d02beedcb94/7e358/8.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/9ba912e6895c15892f3179b098ecf05d/c1ded/9.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="brand-logo-item">
                                        <img src="https://givest-react.pages.dev/static/5cf7f96758862744bd6ffedbeb65aef4/549d2/10.webp"
                                            alt="Image-Givest">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--== End Brand Logo Area ==-->
    </main>
@endsection

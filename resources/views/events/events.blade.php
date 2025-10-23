@extends('layouts.landingpage_layout')

@section('content')
    <div class="wrapper about-page-wrapper">

        <main class="main-content site-wrapper-reveal">
            <!--== Start Page Title Area ==-->
            <section class="page-title-area" data-bg-img="https://www.worldfoodrelief.org/images/asset-hero-3.webp">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content text-center">
                                <h2 class="title text-white">Contact Us</h2>
                                <div class="bread-crumbs"><a href="{{ route('dashboard') }}">Home<span
                                            class="breadcrumb-sep">//</span></a><span class="active">Contact</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End Page Title Area ==-->

            <!--== Start Events Area ==-->
            <section class="events-area events-default-area mb-4">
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

            <!--== Start Brand Logo Area ==-->
            <section class="brand-logo-area brand-logo-default-area">
                {{-- <div class="container">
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
                </div> --}}
            </section>
            <!--== End Brand Logo Area ==-->
        </main>

    </div>
@endsection

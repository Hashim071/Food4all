@extends('layouts.landingpage_layout')
@section('content')
    <div class="wrapper about-page-wrapper">

        <main class="main-content site-wrapper-reveal">
            <!--== Start Page Title Area ==-->
            <section class="page-title-area" data-bg-img="https://www.worldfoodrelief.org/images/headers/about-us.webp">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content text-center">
                                <h2 class="title text-white">About Us</h2>
                                <div class="bread-crumbs"><a href="{{ route('dashboard') }}">Home<span
                                            class="breadcrumb-sep">//</span></a><span class="active">About</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End Page Title Area ==-->

            <!--== Start About Area ==-->
            <section class="about-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="section-title">
                                <h5 class="subtitle line-theme-color">About Us.</h5>
                                <h2 class="title"><span>Food4All</span> is The Non Profitable Organization.</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="thumb thumb-style">
                                <img src="https://www.worldfoodrelief.org/images/about-us.webp" alt="Image-Givest">

                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="about-content">
                                <p class="text-style">
                                    Food4All is a platform dedicated to providing vital support to communities in need. By
                                    connecting generous donors with NGOs that work on the ground, we aim to make food and
                                    other essentials accessible to all, regardless of their circumstances. Our mission is to
                                    fight hunger and malnutrition while ensuring that every donation directly impacts the
                                    lives of those who need it the most.
                                </p>
                                <p class="mb-0">
                                    Founded with the vision of creating a better world, Food4All serves as a bridge between
                                    those who want to make a difference and those who need help. Whether you’re an NGO
                                    working tirelessly to feed communities or a donor looking to contribute to a noble
                                    cause, Food4All ensures that your efforts are recognized and reach those in need. Join
                                    us today in making the world a little brighter, one meal at a time.
                                </p>
                            </div>

                            <div class="content-box-wrp">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="content-box-item mb-md-30">
                                            <h3 class="title">Mission</h3>
                                            <img class="img-line-shape" src="assets/img/shape/line-s1.png"
                                                alt="Image-Givest">
                                            <p>
                                                Food4All is dedicated to bridging the gap between those in need and the
                                                generous donors who want to make a difference. Our platform has been
                                                empowering NGOs and individuals since its inception, providing a simple and
                                                impactful way to help those in need by contributing food and essentials.
                                            </p>
                                            <p class="font-family2 mb-0">
                                                Since our founding, Food4All has become a trusted platform, enabling donors
                                                to easily support NGOs that are actively working on the ground. Our goal is
                                                to ensure that every contribution helps those who need it most, creating a
                                                cycle of generosity and compassion.
                                            </p>

                                            <img class="bg-line-shape" src="assets/img/shape/line5.png" alt="Image-Givest">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="content-box-item" data-bg-color="#fea444">
                                            <h3 class="title">Vission</h3>
                                            <img class="img-line-shape" src="assets/img/shape/line-s1.png"
                                                alt="Image-Givest">
                                            <p>
                                                Food4All is dedicated to bridging the gap between those in need and the
                                                generous donors who want to make a difference. Our platform has been
                                                empowering NGOs and individuals since its inception, providing a simple and
                                                impactful way to help those in need by contributing food and essentials.
                                            </p>
                                            <p class="font-family2 mb-0">
                                                Since our founding, Food4All has become a trusted platform, enabling donors
                                                to easily support NGOs that are actively working on the ground. Our goal is
                                                to ensure that every contribution helps those who need it most, creating a
                                                cycle of generosity and compassion.
                                            </p>
                                            <img class="bg-line-shape" src="assets/img/shape/line5.png" alt="Image-Givest">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End About Area ==-->

            <!--== Start Team Area ==-->
            <section class="team-area team-fluid-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 offset-lg-3 col-xl-4 offset-xl-0">
                            <div class="section-title">
                                <h5 class="subtitle line-theme-color mb-7">Volunteer Team</h5>
                                <h2 class="title title-style">Volunteer Team of Food4All. <img class="img-shape"
                                        src="assets/img/shape/3.png" alt="Image-Givest"></h2>
                                <div class="desc">
                                    <p>
                                        Food4All is dedicated to connecting generous donors with NGOs working to provide
                                        essential food and resources to those in need. Since our inception, we've been a
                                        trusted platform that empowers both donors and NGOs to make a real impact on
                                        communities in need.
                                    </p>
                                    <a href="" class="btn-theme btn-gradient btn-slide">
                                        Donate Now <img class="icon icon-img"
                                            src="{{ asset('assets/img/icons/arrow-line-right2.png') }}" alt="Icon">
                                    </a>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-8">
                            <div class="team-member-items">
                                <div class="swiper-container team-slider-container">
                                    <div class="swiper-wrapper team-slider">
                                        <div class="swiper-slide team-member">
                                            <div class="thumb">
                                                <img src="https://foodfirst.org/wp-content/uploads/2021/08/board-new-1-james-s-1-204x204.png" alt="Image">
                                                <div class="social-icons">
                                                    <a href="#"><i class="icofont-facebook"></i></a>
                                                    <a href="#"><i class="icofont-skype"></i></a>
                                                    <a href="#"><i class="icofont-twitter"></i></a>
                                                </div>
                                            </div>
                                            <div class="content">
                                                <div class="member-info">
                                                    <h4 class="name"><a href="#/">Harvey Harrington</a></h4>
                                                    <h6 class="designation">Senior Volunteer</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide team-member">
                                            <div class="thumb">
                                                <img src="https://foodfirst.org/wp-content/uploads/2021/08/Henry-Headshot-scaled-qr9k45es7v77g7nyz3aua465hy6uuzf62jvfilyvwq-204x204.png" alt="Image">
                                                <div class="social-icons">
                                                    <a href="#"><i class="icofont-facebook"></i></a>
                                                    <a href="#"><i class="icofont-skype"></i></a>
                                                    <a href="#"><i class="icofont-twitter"></i></a>
                                                </div>
                                            </div>
                                            <div class="content">
                                                <div class="member-info">
                                                    <h4 class="name"><a href="#/">Alejandra Bobbitt</a></h4>
                                                    <h6 class="designation">Senior Volunteer</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide team-member">
                                            <div class="thumb">
                                                <img src="https://foodfirst.org/wp-content/uploads/2021/08/board-new-1-King-204x204.png" alt="Image">
                                                <div class="social-icons">
                                                    <a href="#"><i class="icofont-facebook"></i></a>
                                                    <a href="#"><i class="icofont-skype"></i></a>
                                                    <a href="#"><i class="icofont-twitter"></i></a>
                                                </div>
                                            </div>
                                            <div class="content">
                                                <div class="member-info">
                                                    <h4 class="name"><a href="#/">Sherika Hankins</a></h4>
                                                    <h6 class="designation">Senior Volunteer</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End Team Area ==-->



            <!--== Start Testimonial Area ==-->
            <section class="testimonial-area testimonial-default-area bgcolor-theme3">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 col-lg-4 col-xl-5">
                            <div class="title-wrp" data-bg-img="assets/img/testimonial/bg-testi1.jpg">
                                <div class="section-title">
                                    <h5 class="subtitle line-white-color text-white mb-7">Recent Events</h5>
                                    <h2 class="title title-style text-white">What People Say About Us. <img
                                            class="img-shape" src="assets/img/shape/3.png" alt="Image-Givest"></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-7 col-xl-6">
                            <div class="testimonial-content">
                                <div class="testimonial-slider-content">
                                    <div class="swiper-container testimonial-slider-container">
                                        <div class="swiper-wrapper testimonial-slider">
                                            <div class="swiper-slide testimonial-single">
                                                <div class="client-thumb-wrp">
                                                    <div class="client-thumb">
                                                        <img src="assets/img/testimonial/1.png" alt="Image-Givest">
                                                    </div>
                                                    <div class="quote-icon">“</div>
                                                </div>
                                                <div class="client-content">
                                                    <p>The leap into electronic typesetting, essentially unchanged was
                                                        popularised the release Letraset sheets containing and more
                                                        recently desktop publishing like Aldus maker including.</p>
                                                </div>
                                                <div class="client-info">
                                                    <img class="shape-line-img" src="assets/img/shape/line-t1.png"
                                                        alt="Image-Givest">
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
                                                    <p>It is long established fact that reader will distract by the
                                                        readable content a page when looking atten layout. The point of
                                                        using and that it has a normal distribution of letters</p>
                                                </div>
                                                <div class="client-info">
                                                    <img class="shape-line-img" src="assets/img/shape/line-t1.png"
                                                        alt="Image-Givest">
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

        </main>

    </div>
@endsection

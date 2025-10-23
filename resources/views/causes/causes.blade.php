@extends('layouts.landingpage_layout')
@section('content')
    <div class="wrapper about-page-wrapper">
        <main class="main-content site-wrapper-reveal">
            <!--== Start Page Title Area ==-->
            <section class="page-title-area" data-bg-img="https://www.shutterstock.com/image-photo/close-volunteer-packing-donated-food-600nw-2423129055.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="page-title-content text-center">
                                <h2 class="title text-white">Causes Details</h2>
                                <div class="bread-crumbs"><a href="{{ route('dashboard') }}">Home<span
                                            class="breadcrumb-sep">//</span></a><span class="active">Cause</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End Page Title Area ==-->

            <!--== Start Causes Area ==-->
            <section class="causes-details-area">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="causes-details-column">
                                <div class="causes-details-content">
                                    <div class="causes-details">
                                        <div class="thumb">
                                            <img class="w-100" src="https://www.shutterstock.com/image-photo/close-volunteer-packing-donated-food-600nw-2423129055.jpg" alt="Image-Givest">
                                        </div>
                                        <h3 class="cause-title">
                                            Fighting Hunger, One Meal at a Time <br> Together We Can Make a Difference.
                                        </h3>

                                        <div class="donate-info-wrp">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <ul class="donate-info">
                                                        <li class="info-item">
                                                            <span class="info-title">Goal:</span>
                                                            <span class="amount">$ 5,000</span>
                                                        </li>
                                                        <li class="info-item">
                                                            <span class="info-title">Raised:</span>
                                                            <span class="amount">$ 2,000</span>
                                                        </li>
                                                        <li class="info-item">
                                                            <span class="info-title">To Go:</span>
                                                            <span class="amount">$ 1,000</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <!-- Start Progress Item -->
                                                    <div class="progress-item">
                                                        <div class="progress-line">
                                                            <div class="progress-bar-line" data-percent="90%"><span
                                                                    class="percent"></span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <p>
                                            Food4All is dedicated to bridging the gap between those in need and generous
                                            donors who want to make a difference. Our platform connects NGOs working on the
                                            ground with people willing to contribute, ensuring that food and other essential
                                            resources reach those who need it most. Since its launch, Food4All has been
                                            committed to providing effective solutions for hunger relief and essential
                                            support to communities in need.
                                        </p>
                                        <p class="mb-26">
                                            Our mission has been driven by a simple yet powerful idea: every meal donated
                                            can make a significant impact on someone's life. Food4All serves as a trusted
                                            platform that enables donors to support a wide variety of causes, including
                                            hunger alleviation, child nutrition, and disaster relief. Our goal is to ensure
                                            that no one is left behind, with donations making their way directly to where
                                            they are needed.
                                        </p>
                                        <h3>Cause Challenge</h3>
                                        <p>
                                            The challenge is clear: hunger continues to affect millions of people globally,
                                            and without coordinated efforts, it will only worsen. Food4All seeks to unite
                                            individuals, businesses, and NGOs to take on this challenge, making it easier
                                            for people to contribute directly to food relief efforts. By joining forces, we
                                            can ensure that meals and other essentials reach those who need them, providing
                                            them with the means to thrive and overcome difficult circumstances.
                                        </p>
                                        <p class="mb-26">
                                            Over the years, we’ve seen incredible generosity from donors, but the need
                                            continues to grow. As an organization, Food4All remains focused on expanding its
                                            network of NGOs and increasing the availability of resources to combat hunger
                                            and poverty worldwide.
                                        </p>
                                        <h3>Summary And Documents</h3>
                                        <p>
                                            As part of our commitment to transparency and accountability, Food4All provides
                                            detailed reports on the use of funds and resources donated through the platform.
                                            Our annual reports, available for download, provide a comprehensive overview of
                                            the impact made through donations, how funds are allocated, and the lives
                                            changed as a result of your contributions.
                                        </p>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="document-item mb-xs-10">
                                                    <h4>Documents.pdf</h4>
                                                    <img src="assets/img/icons/file.png" alt="Icon">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="document-item bgcolor-theme2">
                                                    <h4>Documents.pdf</h4>
                                                    <img src="assets/img/icons/file.png" alt="Icon">
                                                </div>
                                            </div>
                                        </div>
                                        <p>
                                            Food4All is dedicated to bridging the gap between those in need and generous
                                            donors who want to make a difference. Since our inception, Food4All has been
                                            committed to providing an easy and transparent way for individuals and
                                            businesses to donate food and essentials directly to NGOs working on the ground.
                                            Our platform has played a crucial role in alleviating hunger, providing
                                            nourishment, and ensuring that no one goes to bed hungry.
                                        </p>
                                        <p>
                                            Over the years, Food4All has become a trusted platform for food donations and
                                            aid distribution. We have partnered with various NGOs, charities, and
                                            organizations to provide food relief to communities that are struggling with
                                            poverty, natural disasters, and other crises. Our mission continues to grow as
                                            we work tirelessly to ensure that every contribution reaches those in need
                                            quickly and efficiently.
                                        </p>
                                        <p></p>

                                    </div>
                                    
                                    <div class="donation-form bgcolor-theme3">
                                        <div class="section-title">
                                            <h5 class="subtitle line-theme-color mb-14">Make A Donation</h5>
                                            <h2 class="title text-white">Donate Now</h2>
                                            <img class="line-shape" src="assets/img/shape/line-t3.png"
                                                alt="Image-Givest">
                                        </div>
                                        <form action="#">
                                            <div class="amount-info">
                                                <div class="donate-amount">$20</div>
                                                <div class="donate-amount">$50</div>
                                                <div class="donate-amount">$200</div>
                                                <div class="donate-amount donate-custom-amount">
                                                    <input class="form-control" type="text" placeholder="Custom">
                                                </div>
                                            </div>
                                            <div class="payment-method-wrp">
                                                <h4>Payment Method:</h4>
                                                <div class="payment-method">
                                                    <div class="payment-type">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="inlineRadioOptions" id="inlineRadio1"
                                                                value="option1">
                                                            <label class="form-check-label"
                                                                for="inlineRadio1">Offline</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="inlineRadioOptions" id="inlineRadio2"
                                                                value="option2">
                                                            <label class="form-check-label" for="inlineRadio2">Credit
                                                                Card</label>
                                                        </div>
                                                    </div>
                                                    <img src="assets/img/photos/payment-card.png" alt="Image-Givest">
                                                </div>
                                            </div>
                                            <div class="personal-info">
                                                <h4>Personal Info:</h4>
                                                <div class="row row-gutter-20">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input class="form-control" type="text" name="con_name"
                                                                placeholder="Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input class="form-control" type="email" name="con_email"
                                                                placeholder="Email">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input class="form-control" type="text" name="con_phone"
                                                                placeholder="Phone">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input class="form-control" type="text" name="con_address"
                                                                placeholder="Address">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group mb-0">
                                                            <textarea class="form-control textarea" name="con_message" placeholder="Message"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="btn-wrp">
                                                <a href="#/" class="btn-theme btn-gradient btn-slide">Donate Now <img
                                                        class="icon icon-img" src="assets/img/icons/arrow-line-right2.png"
                                                        alt="Icon"></a>
                                                <a href="#/" class="btn-theme btn-gradient btn-border">Total
                                                    Donation:
                                                    $50</a>
                                            </div>
                                        </form>
                                        <div class="layer-style">
                                            <img class="layer-style1" src="assets/img/shape/form-shape1.png"
                                                alt="Image-Givest">
                                            <img class="layer-style2" src="assets/img/shape/form-shape2.png"
                                                alt="Image-Givest">
                                        </div>
                                    </div>
                                </div>
                                <div class="sidebar-area">
                                    <div class="widget">
                                        <h3 class="widget-title">Search Here</h3>
                                        <div class="separator-line">
                                            <img class="me-1" src="assets/img/shape/line-t2.png" alt="Image-Givest">
                                        </div>
                                        <div class="widget-search-box">
                                            <form action="#" method="post">
                                                <div class="form-input-item">
                                                    <label for="search2" class="sr-only">Search Here</label>
                                                    <input type="text" id="search2" placeholder="Search here">
                                                    <button type="submit" class="btn-src">
                                                        <i class="icofont-search-1"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="widget">
                                        <h3 class="widget-title">Causes Categories</h3>
                                        <div class="separator-line">
                                            <img class="me-1" src="assets/img/shape/line-t2.png" alt="Image-Givest">
                                        </div>
                                        <div class="widget-category">
                                            <a href="causes-details.html">Clean Water <span>(18)</span></a>
                                            <a href="causes-details.html">Children Education <span>(06)</span></a>
                                            <a href="causes-details.html">Healty Food <span>(19)</span></a>
                                            <a href="causes-details.html">Food And Water <span>(27)</span></a>
                                            <a href="causes-details.html">National Charity <span>(27)</span></a>
                                        </div>
                                    </div>
                                    <div class="widget">
                                        <h3 class="widget-title">Urgent Causes</h3>
                                        <div class="separator-line">
                                            <img class="me-1" src="assets/img/shape/line-t2.png" alt="Image-Givest">
                                        </div>
                                        {{-- <div class="widget-causes-item">
                                            <div class="thumb">
                                                <img src="assets/img/causes/w1.jpg" alt="Givest-HasTech">
                                            </div>
                                            <div class="content">
                                                <h4 class="title"><a href="causes-details.html">Need School For Uganda
                                                        Poor
                                                        Children.</a></h4>
                                                <ul class="donate-info">
                                                    <li class="info-item">
                                                        <span class="info-title">Goal:</span>
                                                        <span class="amount">$ 5,000</span>
                                                    </li>
                                                    <li class="info-item">
                                                        <span class="info-title">Raised:</span>
                                                        <span class="amount">$ 2,000</span>
                                                    </li>
                                                </ul>
                                                <!-- Start Progress Item -->
                                                <div class="progress-item">
                                                    <div class="progress-line">
                                                        <div class="progress-bar-line" data-percent="75%"><span
                                                                class="percent"></span></div>
                                                    </div>
                                                </div>
                                                <form action="#">
                                                    <div class="amount-info">
                                                        <div class="donate-amount">$20</div>
                                                        <div class="donate-amount">$35</div>
                                                        <div class="donate-amount">$48</div>
                                                        <div class="donate-amount me-0">$90</div>
                                                        <div class="donate-amount donate-custom-amount">
                                                            <input class="form-control" type="text"
                                                                placeholder="Custome Amount">
                                                        </div>
                                                    </div>
                                                    <a class="btn-theme btn-gradient btn-slide"
                                                        href="#"><span>Donate
                                                            Now <img class="icon icon-img"
                                                                src="assets/img/icons/arrow-line-right2.png"
                                                                alt="Icon"></span></a>
                                                </form>
                                            </div>
                                        </div> --}}
                                    </div>
                                    <div class="widget mb-0 pb-3">
                                        <h3 class="widget-title">Popular Tags</h3>
                                        <div class="separator-line">
                                            <img class="me-1" src="assets/img/shape/line-t2.png" alt="Image-Givest">
                                        </div>
                                        <div class="widget-tags">
                                            <ul>
                                                <li><a href="#/">Food Relief</a></li>
                                                <li><a href="#/">Hunger Alleviation</a></li>
                                                <li><a class="style2" href="#/">Education Support</a></li>
                                                <li><a class="style2" href="#/">Health Aid</a></li>
                                                <li><a href="#/">Disaster Relief</a></li>
                                                <li><a href="#/">Child Nutrition</a></li>
                                                <li><a class="style2" href="#/">Donation Campaigns</a></li>
                                                <li><a class="style2" href="#/">Non-Profit Initiatives</a></li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--== End Causes Area ==-->
        </main>
    </div>
@endsection

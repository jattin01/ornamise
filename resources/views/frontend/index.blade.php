<!DOCTYPE html>

<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">
<!--<![endif]-->

@include('frontend.layouts.css')

<body>

    <!-- Scroll Top -->
    <button id="goTop">
        <span class="border-progress"></span>
        <span class="icon icon-arrow-right-2"></span>
    </button>

    <!-- preload -->
    <div class="preload preload-container" id="preload">
        <div class="preload-logo">
            <div class="spinner"></div>
        </div>
    </div>
    <!-- /preload -->

    <div id="wrapper">
        <!-- Top Bar-->
        @include('frontend.layouts.topbar')
        <!-- /Top Bar -->
        <!-- Header -->
        @include('frontend.layouts.header')
        <!-- /Header -->
        <!-- Baner Slider -->
        <div class="tf-slideshow">
            <div dir="ltr" class="swiper tf-swiper sw-slide-show slider_effect_fade-md" data-preview="3" data-tablet="2" data-mobile-sm="1"
                data-mobile="1" data-pagination="1" data-pagination-sm="1" data-pagination-md="2" data-pagination-lg="3">
                <div class="swiper-wrapper">
                    <!-- item 1 -->
                    <div class="swiper-slide">
                        <div class="slider_wrap style-2">
                            <span class="sld-overlay fade-item fade-box"></span>
                            <div class="sld-image">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/slider/slider-7.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/slider/slider-7.jpg')}}" alt="" class="lazyload">
                            </div>
                            <div class="sld-content">
                                <div class="container">
                                    <div class="content-sld text-center">
                                        <p class="text-white text-uppercase fade-item fade-item-1">ring collection</p>
                                        <h2 class="title-sld-4 font-2 fade-item fade-item-2">
                                            Rings of <span class="fst-italic fw-normal">Radiance</span>
                                        </h2>
                                        <div class="fade-item fade-item-3">
                                            <a href="shop-default.html" class="tf-btn type-large style-white-2">
                                                Shop Now
                                                <i class="icon-arrow-right fs-24"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 2 -->
                    <div class="swiper-slide">
                        <div class="slider_wrap style-2">
                            <span class="sld-overlay fade-item fade-box"></span>
                            <div class="sld-image">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/slider/slider-8.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/slider/slider-8.jpg')}}" alt="" class="lazyload">
                            </div>
                            <div class="sld-content">
                                <div class="container">
                                    <div class="content-sld text-center">
                                        <p class="text-white text-uppercase fade-item fade-item-1">winter collection</p>
                                        <h2 class="title-sld-4 font-2 fade-item fade-item-2">
                                            Frosted <span class="fst-italic fw-normal">Elegance</span>
                                        </h2>
                                        <div class="fade-item fade-item-3">
                                            <a href="shop-default.html" class="tf-btn type-large style-white-2">
                                                Shop Now
                                                <i class="icon-arrow-right fs-24"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item 3 -->
                    <div class="swiper-slide">
                        <div class="slider_wrap style-2">
                            <span class="sld-overlay fade-item fade-box"></span>
                            <div class="sld-image">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/slider/slider-9.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/slider/slider-9.jpg')}}" alt="" class="lazyload">
                            </div>
                            <div class="sld-content">
                                <div class="container">
                                    <div class="content-sld text-center">
                                        <p class="text-white text-uppercase fade-item fade-item-1">essential collection</p>
                                        <h2 class="title-sld-4 font-2 fade-item fade-item-2">
                                            Everyday <span class="fst-italic fw-normal">Essentials</span>
                                        </h2>
                                        <div class="fade-item fade-item-3">
                                            <a href="shop-default.html" class="tf-btn type-large style-white-2">
                                                Shop Now
                                                <i class="icon-arrow-right fs-24"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sw-dot-default style-white tf-sw-pagination"></div>
            </div>
        </div>
        <!-- /Baner Slider -->
        <!-- Icon Box -->
        <div class="flat-spacing-13 bg-earth-brown">
            <div class="container-7">
                <div class="tf-swiper swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1" data-space-lg="80"
                    data-space-md="30" data-space="15" data-pagination="1" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                    <div class="swiper-wrapper">
                        <!-- item 1 -->
                        <div class="swiper-slide">
                            <div class="box_icon--V01 style_2 wow fadeInLeft">
                                <span class="icon">
                                    <i class="icon-box"></i>
                                </span>
                                <div class="content">
                                    <h4 class="title text-white">Free Shipping</h4>
                                    <p class="text text-white">Enjoy free shipping on all orders</p>
                                </div>
                            </div>
                        </div>
                        <!-- item 2 -->
                        <div class="swiper-slide">
                            <div class="box_icon--V01 style_2 wow fadeInLeft" data-wow-delay="0.1s">
                                <span class="icon">
                                    <i class="icon-credit-card"></i>
                                </span>
                                <div class="content">
                                    <h4 class="title text-white">Flexible Payment</h4>
                                    <p class="text text-white">Pay with Multiple Credit Cards</p>
                                </div>
                            </div>
                        </div>
                        <!-- item 3 -->
                        <div class="swiper-slide">
                            <div class="box_icon--V01 style_2 wow fadeInLeft" data-wow-delay="0.2s">
                                <span class="icon">
                                    <i class="icon-return"></i>
                                </span>
                                <div class="content">
                                    <h4 class="title text-white">14 - Days Return</h4>
                                    <p class="text text-white">Free return/exchange within 30 days</p>
                                </div>
                            </div>
                        </div>
                        <!-- item 4 -->
                        <div class="swiper-slide">
                            <div class="box_icon--V01 style_2 wow fadeInLeft" data-wow-delay="0.3s">
                                <span class="icon">
                                    <i class="icon-headphone"></i>
                                </span>
                                <div class="content">
                                    <h4 class="title text-white">Premium Support</h4>
                                    <p class="text text-white">Enjoy our premium support</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sw-dot-default style-white tf-sw-pagination"></div>
                </div>
            </div>
        </div>
        <!-- /Icon Box -->
        <!-- Banner Image Text -->
        <div class="flat-spacing-12 pb-0">
            <div class="container">
                <div class="banner_V05 style-2">
                    <div class="shape-image wow fadeInUp">
                        <div class="image">
                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/banner/banner-12.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/banner/banner-12.jpg')}}" alt="Banner" class="lazyload">
                        </div>
                        <span class="line-circle"></span>
                        <img class="img-ic-star" src="{{URL::asset('frontend/vemus-package/vemus/icon/dou-star.svg')}}" alt="">
                    </div>
                    <div class="bn-content wow fadeInUp">
                        <h6 class="text-uppercase">About Vemus</h6>
                        <h2 class="title font-2 fw-normal">Crafting <span class="fst-italic">Timeless</span> Elegance</h2>
                        <p class="sub-title text-main-4">
                            At Vemus, we believe every piece tells a story. Founded on passion and precision, our curated collections blend
                            traditional craftsmanship with modern design. We create jewelry that not only complements your style but also celebrates
                            the moments that matter. Discover our journey of beauty, innovation, and unwavering quality.
                        </p>
                        <a href="about-us.html" class="tf-btn type-large">
                            our story
                            <i class="icon-arrow-right-2 fs-24"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="container border-bt-13 flat-spacing pt-0"></div>
        </div>
        <!-- /Banner Image Text -->
        <!-- Best Seller -->
        <section class="flat-spacing flat-animate-tab product-tablist">
            <div class="container">
                <div class="sect-top align-items-end wow fadeInUp">
                    <h2 class="s-title font-2 text-capitalize"><span class="fst-italic">Best</span> Sellers</h2>
                    <ul class="tab-prd" role="tablist">
                        <li>
                            <h5><a href="#ring" class="btn-tab active" data-bs-toggle="tab">bracelets</a></h5>
                        </li>
                        <li>
                            <h5><a href="#bracelet" class="btn-tab" data-bs-toggle="tab">necklaces</a></h5>
                        </li>
                        <li>
                            <h5><a href="#necklace" class="btn-tab" data-bs-toggle="tab">rings</a></h5>
                        </li>
                        <li>
                            <h5><a href="#earring" class="btn-tab" data-bs-toggle="tab">earrings</a></h5>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active show" id="ring" role="tabpanel">
                        <div class="tf-btn-swiper-item wow fadeInUp">
                            <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2"
                                data-pagination-md="3" data-pagination-lg="4">
                                <div class="swiper-wrapper">
                                    <!-- item 1 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 type-space-35">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickAdd" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Quick Add</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Oval Yellow Diamond Double Halo Engagement Ring
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 2 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 type-space-35">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box count-down">
                                                    <div class="countdown-V02">
                                                        <div class="js-countdown" data-timer="102738" data-labels="d : ,h : ,m : , s">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Small Earrings In Gold with Diamond
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$3,370.00</span>
                                                    <span class=" price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 3 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 type-space-35">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box bg-primary">
                                                    <div class="marquee-sale infiniteSlide" data-clone="2">
                                                        <!-- clone 1 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 2 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 3 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 4 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 5 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 6 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sixteen Stone Narrow Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$2,499.00</span>
                                                    <span class=" price-old fw-normal">$2,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 4 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 type-space-35 out-of-stock">
                                            <div class="card_product-wrapper">
                                                <a href="product-notify-avaiable.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <a href="#unavailable" data-bs-toggle="modal" class="variant-box stock bg-main link text-white">
                                                    <p class="text-center d-none d-md-block">Notify Me When Available</p>
                                                    <p class="text-center d-md-none">Notify Me</p>
                                                </a>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-notify-avaiable.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sparkling Moon & Star Stud Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 5 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 type-space-35">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Emerald-cut Halo Engagement Ring with a Diamond Platinum Band
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$3,370.00</span>
                                                    <span class="price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sw-dot-default tf-sw-pagination"></div>
                            </div>
                            <div class="nav-swiper style-2 nav-prev-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-left"></i>
                            </div>
                            <div class="nav-swiper style-2 nav-next-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="bracelet" role="tabpanel">
                        <div class="tf-btn-swiper-item">
                            <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2"
                                data-pagination-md="3" data-pagination-lg="4">
                                <div class="swiper-wrapper">
                                    <!-- item 1 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickAdd" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Quick Add</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Oval Yellow Diamond Double Halo Engagement Ring
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 2 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box count-down">
                                                    <div class="countdown-V02">
                                                        <div class="js-countdown" data-timer="102738" data-labels="d : ,h : ,m : , s">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Small Earrings In Gold with Diamond
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$3,370.00</span>
                                                    <span class=" price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 3 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box bg-primary">
                                                    <div class="marquee-sale infiniteSlide" data-clone="2">
                                                        <!-- clone 1 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 2 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 3 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 4 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 5 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 6 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sixteen Stone Narrow Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$2,499.00</span>
                                                    <span class=" price-old fw-normal">$2,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 4 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 out-of-stock">
                                            <div class="card_product-wrapper">
                                                <a href="product-notify-avaiable.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <a href="#unavailable" data-bs-toggle="modal" class="variant-box stock bg-main link text-white">
                                                    <p class="text-center d-none d-md-block">Notify Me When Available</p>
                                                    <p class="text-center d-md-none">Notify Me</p>
                                                </a>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-notify-avaiable.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sparkling Moon & Star Stud Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 5 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickAdd" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Quick Add</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Emerald-cut Halo Engagement Ring with a Diamond Platinum Band
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$3,370.00</span>
                                                    <span class="price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sw-dot-default tf-sw-pagination"></div>
                            </div>
                            <div class="nav-swiper style-2 nav-prev-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-left"></i>
                            </div>
                            <div class="nav-swiper style-2 nav-next-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="necklace" role="tabpanel">
                        <div class="tf-btn-swiper-item">
                            <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2"
                                data-pagination-md="3" data-pagination-lg="4">
                                <div class="swiper-wrapper">
                                    <!-- item 1 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickAdd" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Quick Add</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Oval Yellow Diamond Double Halo Engagement Ring
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 2 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box count-down">
                                                    <div class="countdown-V02">
                                                        <div class="js-countdown" data-timer="102738" data-labels="d : ,h : ,m : , s">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Small Earrings In Gold with Diamond
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$3,370.00</span>
                                                    <span class=" price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 3 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box bg-primary">
                                                    <div class="marquee-sale infiniteSlide" data-clone="2">
                                                        <!-- clone 1 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 2 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 3 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 4 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 5 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 6 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sixteen Stone Narrow Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$2,499.00</span>
                                                    <span class=" price-old fw-normal">$2,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 4 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 out-of-stock">
                                            <div class="card_product-wrapper">
                                                <a href="product-notify-avaiable.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <a href="#unavailable" data-bs-toggle="modal" class="variant-box stock bg-main link text-white">
                                                    <p class="text-center d-none d-md-block">Notify Me When Available</p>
                                                    <p class="text-center d-md-none">Notify Me</p>
                                                </a>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-notify-avaiable.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sparkling Moon & Star Stud Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 5 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickAdd" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Quick Add</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Emerald-cut Halo Engagement Ring with a Diamond Platinum Band
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$3,370.00</span>
                                                    <span class="price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sw-dot-default tf-sw-pagination"></div>
                            </div>
                            <div class="nav-swiper style-2 nav-prev-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-left"></i>
                            </div>
                            <div class="nav-swiper style-2 nav-next-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="earring" role="tabpanel">
                        <div class="tf-btn-swiper-item">
                            <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1"
                                data-space-lg="30" data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2"
                                data-pagination-md="3" data-pagination-lg="4">
                                <div class="swiper-wrapper">
                                    <!-- item 1 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-54.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-55.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickAdd" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Quick Add</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Oval Yellow Diamond Double Halo Engagement Ring
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 2 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-56.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-57.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box count-down">
                                                    <div class="countdown-V02">
                                                        <div class="js-countdown" data-timer="102738" data-labels="d : ,h : ,m : , s">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Small Earrings In Gold with Diamond
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$3,370.00</span>
                                                    <span class=" price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 3 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-58.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-59.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item sale">30% OFF</span>
                                                </div>
                                                <div class="variant-box bg-primary">
                                                    <div class="marquee-sale infiniteSlide" data-clone="2">
                                                        <!-- clone 1 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 2 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 3 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 4 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 5 -->
                                                        <p class="text-caption text-white">30% OFF</p>
                                                        <i class="icon-thunder text-white"></i>
                                                        <!-- clone 6 -->
                                                        <p class="text-caption text-white">Selling fast</p>
                                                        <i class="icon-thunder text-white"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sixteen Stone Narrow Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5 text-secondary">$2,499.00</span>
                                                    <span class=" price-old fw-normal">$2,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 4 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01 out-of-stock">
                                            <div class="card_product-wrapper">
                                                <a href="product-notify-avaiable.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-4.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-13.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <a href="#unavailable" data-bs-toggle="modal" class="variant-box stock bg-main link text-white">
                                                    <p class="text-center d-none d-md-block">Notify Me When Available</p>
                                                    <p class="text-center d-md-none">Notify Me</p>
                                                </a>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-notify-avaiable.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Sparkling Moon & Star Stud Earrings
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$2,499.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- item 5 -->
                                    <div class="swiper-slide">
                                        <div class="card_product--V01">
                                            <div class="card_product-wrapper">
                                                <a href="product-default.html" class="product-img">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}"
                                                        alt="Image Product" class="lazyload img-product">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}"
                                                        alt="Image Product" class="lazyload img-hover">
                                                </a>
                                                <ul class="list-product-btn">
                                                    <li class="wishlist">
                                                        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-heart-2"></span>
                                                            <span class="tooltip">Add to Wishlist</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-shop-cart"></span>
                                                            <span class="tooltip">Add to Cart</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip tooltip-left box-icon quickview">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick View</span>
                                                        </a>
                                                    </li>
                                                    <li class="compare">
                                                        <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                            class="hover-tooltip tooltip-left box-icon">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Add to Compare</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="badge-box">
                                                    <span class="badge-item new">NEW IN</span>
                                                </div>
                                                <div class="variant-box">
                                                    <p class="size-box text-center text-caption">
                                                        3 sizes are available
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="card_product-info">
                                                <ul class="rate-wrap">
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                    <li><i class="icon-star"></i></li>
                                                </ul>
                                                <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                                    Emerald-cut Halo Engagement Ring with a Diamond Platinum Band
                                                </a>
                                                <div class="price-wrap">
                                                    <span class="price-new h5">$3,370.00</span>
                                                    <span class="price-old fw-normal">$3,899.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sw-dot-default tf-sw-pagination"></div>
                            </div>
                            <div class="nav-swiper style-2 nav-prev-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-left"></i>
                            </div>
                            <div class="nav-swiper style-2 nav-next-swiper d-none d-xxl-flex">
                                <i class="icon-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Best Seller -->
        <!-- Banner Promo -->
        <div class="banner_V02 hover-img">
            <div class="bn-image img-style">
                <img src="{{URL::asset('frontend/vemus-package/vemus/images/banner/banner-13.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/banner/banner-13.jpg')}}" alt="" class="lazyload">
            </div>
            <div class="bn-content bg-linear-dark-brown text-white">
                <h6 class="caption text-uppercase text-white mb-0 wow fadeInUp">discount code: vemus20off</h6>
                <h2 class="title font-2 fw-normal text-white wow fadeInUp"><span class="fst-italic">Unveil</span> Your Sparkle</h2>
                <p class="sub-title mb_xxl-60 text-white wow fadeInUp">
                    Discover our handcrafted jewelry collection designed to elevate your style. Enjoy <br class="d-none d-xxl-block">
                    exclusive deals and limited-time offers—your moment to shine is now!
                </p>
                <a href="shop-collection-list.html" class="tf-btn style-white-2 type-large wow fadeInUp">
                    Shop Now
                    <i class="icon icon-arrow-right-2"></i>
                </a>
            </div>
        </div>
        <!-- /Banner Promo -->
        <!-- Category Grid -->
        <section class="flat-spacing-3">
            <div class="container">
                <div class="sect-top center text-center wow fadeInUp">
                    <h2 class="s-title font-2 text-capitalize"><span class="fst-italic">Our</span> Categories</h2>
                    <p class="s-sub-title">
                        Explore our collection of sophisticated, modern designs that make a statement without saying a word.
                        <br class="d-none d-xl-block">
                        Find your signature look today.
                    </p>
                </div>
                <div class="tf-grid-layout  sm-col-2 xl-col-3 category-grid wow fadeInUp">
                    <div class="item_1">
                        <a href="shop-default.html" class="wg-category hover-img4">
                            <div class="image img-style4">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-1.jpg')}}" alt="" class="lazyload">
                            </div>
                            <h3 class="btn-view link">
                                UNDER $100
                                <i class="icon icon-arrow-top-right"></i>
                            </h3>
                        </a>
                        <a href="shop-default.html" class="wg-category hover-img4">
                            <div class="image img-style4">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-2.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-2.jpg')}}" alt="" class="lazyload">
                            </div>
                            <h3 class="btn-view link">
                                UNDER $92
                                <i class="icon icon-arrow-top-right"></i>
                            </h3>
                        </a>
                    </div>
                    <div class="item_2">
                        <a href="shop-default.html" class="wg-category hover-img4">
                            <div class="image img-style4">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-3.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-3.jpg')}}" alt="" class="lazyload">
                            </div>
                            <h3 class="btn-view link">
                                UNDER $63
                                <i class="icon icon-arrow-top-right"></i>
                            </h3>
                        </a>
                    </div>
                    <div class="item_3">
                        <a href="shop-default.html" class="wg-category hover-img4">
                            <div class="image img-style4">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-4.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-4.jpg')}}" alt="" class="lazyload">
                            </div>
                            <h3 class="btn-view link">
                                UNDER $88
                                <i class="icon icon-arrow-top-right"></i>
                            </h3>
                        </a>
                        <a href="shop-default.html" class="wg-category hover-img4">
                            <div class="image img-style4">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-5.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/collections/category-5.jpg')}}" alt="" class="lazyload">
                            </div>
                            <h3 class="btn-view link">
                                UNDER $79
                                <i class="icon icon-arrow-top-right"></i>
                            </h3>
                        </a>
                    </div>

                </div>
            </div>
        </section>
        <!-- /Category Grid -->
        <!-- Marquee -->
        <div class="">
            <div class="tf_marquee-V01 style_2 infiniteSlide" data-speed="100" data-clone="5">
                <!-- clone 1 -->
                <p class="text-main-9">Black Friday Sale</p>
                <img src="{{URL::asset('frontend/vemus-package/vemus/icon/diamond-2.svg')}}" alt="Icon">
                <p class="text-clip">New Season Essential</p>
                <img src="{{URL::asset('frontend/vemus-package/vemus/icon/diamond-3.svg')}}" alt="Icon">
                <!-- clone 2 -->
                <p class="text-main-9">Black Friday Sale</p>
                <img src="{{URL::asset('frontend/vemus-package/vemus/icon/diamond-2.svg')}}" alt="Icon">
                <p class="text-clip">New Season Essential</p>
                <img src="{{URL::asset('frontend/vemus-package/vemus/icon/diamond-3.svg')}}" alt="Icon">
            </div>
        </div>
        <!-- /Marquee -->
        <!-- Flash Sale -->
        <section class="flat-spacing-12">
            <div class="container">
                <div class="sect-top align-items-end wow fadeInUp">
                    <h2 class="s-title font-2 text-capitalize"><span class="fst-italic">Flash</span> Sale</h2>
                    <div class="countdown-V05">
                        <div class="js-countdown cd-custom" data-timer="102738" data-labels="Day ,Hours ,Minutes ,Seconds">
                        </div>
                    </div>
                </div>
                <div class="tf-btn-swiper-item wow fadeInUp">
                    <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1" data-space-lg="30"
                        data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- item 1 -->
                            <div class="swiper-slide">
                                <div class="card_product--V01 type-space-35">
                                    <div class="card_product-wrapper">
                                        <a href="product-default.html" class="product-img">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-52.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-52.jpg')}}" alt="Image Product"
                                                class="lazyload img-product">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-51.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-51.jpg')}}" alt="Image Product"
                                                class="lazyload img-hover">
                                        </a>
                                        <ul class="list-product-btn">
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-heart-2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-shop-cart"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="badge-box">
                                            <span class="badge-item sale">30% OFF</span>
                                        </div>
                                    </div>
                                    <div class="card_product-info">
                                        <ul class="rate-wrap">
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                        </ul>
                                        <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                            Dança Ring
                                        </a>
                                        <div class="price-wrap">
                                            <span class="price-new h5 text-secondary">$2,499.00</span>
                                            <span class=" price-old fw-normal">$2,899.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 2 -->
                            <div class="swiper-slide">
                                <div class="card_product--V01 type-space-35">
                                    <div class="card_product-wrapper">
                                        <a href="product-default.html" class="product-img">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" alt="Image Product"
                                                class="lazyload img-product">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-29.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-29.jpg')}}" alt="Image Product"
                                                class="lazyload img-hover">
                                        </a>
                                        <ul class="list-product-btn">
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-heart-2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-shop-cart"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="badge-box">
                                            <span class="badge-item new">NEW IN</span>
                                        </div>
                                    </div>
                                    <div class="card_product-info">
                                        <ul class="rate-wrap">
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                        </ul>
                                        <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                            Engagement Ring in 18k Yellow Gold
                                        </a>
                                        <div class="price-wrap">
                                            <span class="price-new h5">$3,370.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 3 -->
                            <div class="swiper-slide">
                                <div class="card_product--V01 type-space-35">
                                    <div class="card_product-wrapper">
                                        <a href="product-default.html" class="product-img">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-50.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-50.jpg')}}" alt="Image Product"
                                                class="lazyload img-product">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-21.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-21.jpg')}}" alt="Image Product"
                                                class="lazyload img-hover">
                                        </a>
                                        <ul class="list-product-btn">
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-heart-2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-shop-cart"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="badge-box">
                                            <span class="badge-item sale">30% OFF</span>
                                        </div>
                                    </div>
                                    <div class="card_product-info">
                                        <ul class="rate-wrap">
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                        </ul>
                                        <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                            Teardrop Earrings
                                        </a>
                                        <div class="price-wrap">
                                            <span class="price-new h5 text-secondary">$2,499.00</span>
                                            <span class=" price-old fw-normal">$2,899.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 4 -->
                            <div class="swiper-slide">
                                <div class="card_product--V01 type-space-35">
                                    <div class="card_product-wrapper">
                                        <a href="product-default.html" class="product-img">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" alt="Image Product"
                                                class="lazyload img-product">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-40.jpg')}}" alt="Image Product"
                                                class="lazyload img-hover">
                                        </a>
                                        <ul class="list-product-btn">
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-heart-2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-shop-cart"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip tooltip-left box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare"
                                                    class="hover-tooltip tooltip-left box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="badge-box">
                                            <span class="badge-item new">NEW IN</span>
                                        </div>
                                    </div>
                                    <div class="card_product-info">
                                        <ul class="rate-wrap">
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                        </ul>
                                        <a href="product-default.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                            White Sapphire Ring in 10K White Gold
                                        </a>
                                        <div class="price-wrap">
                                            <span class="price-new h5">$3,370.00</span>
                                            <span class="price-old fw-normal">$3,899.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 5 -->
                            <div class="swiper-slide">
                                <div class="card_product--V01 type-space-35 out-of-stock">
                                    <div class="card_product-wrapper">
                                        <a href="product-notify-avaiable.html" class="product-img">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-41.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-41.jpg')}}" alt="Image Product"
                                                class="lazyload img-product">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-42.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-42.jpg')}}" alt="Image Product"
                                                class="lazyload img-hover">
                                        </a>
                                        <a href="#unavailable" data-bs-toggle="modal" class="variant-box stock bg-main link text-white">
                                            <p class="text-center d-none d-md-block">Notify Me When Available</p>
                                            <p class="text-center d-md-none">Notify Me</p>
                                        </a>
                                    </div>
                                    <div class="card_product-info">
                                        <ul class="rate-wrap">
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                            <li><i class="icon-star"></i></li>
                                        </ul>
                                        <a href="product-notify-avaiable.html" class="name-product h5 fw-normal link text-line-clamp-2">
                                            White Sapphire Ring in 10K White Gold
                                        </a>
                                        <div class="price-wrap">
                                            <span class="price-new h5">$2,499.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sw-dot-default tf-sw-pagination"></div>
                    </div>
                    <div class="nav-swiper style-2 nav-prev-swiper d-none d-xxl-flex">
                        <i class="icon-arrow-left"></i>
                    </div>
                    <div class="nav-swiper style-2 nav-next-swiper d-none d-xxl-flex">
                        <i class="icon-arrow-right"></i>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Flash Sale -->
        <!-- Testimonial -->
        <section class="themesFlat">
            <div class="flat-spacing-7 parallaxie" style='background-image: url("{{URL::asset('frontend/vemus-package/vemus/images/section/bg-2.jpg')}}");'>
                <div class="container">
                    <div class="sect-top align-items-end wow fadeInUp">
                        <h2 class="s-title font-2 text-white text-capitalize">
                            Customer <span class="fst-italic">Reviews</span>
                        </h2>
                        <div class="group-btn-slider style-white">
                            <div class="nav-prev-swiper tf-sw-nav">
                                <i class="icon-arrow-left"></i>
                            </div>
                            <div class="nav-next-swiper tf-sw-nav">
                                <i class="icon-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="1" data-space-lg="30"
                        data-space-md="20" data-space="15" data-pagination="1" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- item 1 -->
                            <div class="swiper-slide">
                                <div class="box_testimonial--V02 wow fadeInLeft">
                                    <div class="box_testimonial-content">
                                        <div class="tes-head">
                                            <ul class="rate-wrap">
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                            </ul>
                                            <div class="author-info">
                                                <p class="name">Vincent P.</p>
                                                <p class="verify">

                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g>
                                                            <path
                                                                d="M7 14C10.866 14 14 10.866 14 7C14 3.13401 10.866 0 7 0C3.13401 0 0 3.13401 0 7C0 10.866 3.13401 14 7 14Z"
                                                                fill="#48B02C" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M5.30268 8.96231L10.2357 4.02924C10.306 3.95923 10.4011 3.91992 10.5003 3.91992C10.5995 3.91992 10.6946 3.95923 10.7649 4.02924L11.2444 4.50877C11.3144 4.57902 11.3537 4.67416 11.3537 4.77334C11.3537 4.87251 11.3144 4.96765 11.2444 5.0379L6.30583 9.97097C6.23582 10.0393 6.14186 10.0776 6.04402 10.0776C5.94618 10.0776 5.85222 10.0393 5.78221 9.97097L5.30268 9.49145C5.23267 9.42119 5.19336 9.32606 5.19336 9.22688C5.19336 9.1277 5.23267 9.03256 5.30268 8.96231Z"
                                                                fill="white" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M3.76447 5.95293L6.7684 8.96238C6.83841 9.03263 6.87772 9.12776 6.87772 9.22694C6.87772 9.32612 6.83841 9.42126 6.7684 9.49151L6.29439 9.96553C6.22413 10.0355 6.129 10.0748 6.02982 10.0748C5.93064 10.0748 5.8355 10.0355 5.76525 9.96553L2.7558 6.96159C2.68579 6.89134 2.64648 6.7962 2.64648 6.69702C2.64648 6.59784 2.68579 6.50271 2.7558 6.43246L3.23533 5.95844C3.30558 5.88843 3.40072 5.84912 3.4999 5.84912C3.59908 5.84912 3.69421 5.88292 3.76447 5.95293Z"
                                                                fill="white" />
                                                        </g>
                                                    </svg>

                                                    Verified
                                                </p>
                                            </div>
                                        </div>
                                        <div class="tes-text">
                                            <h5>LOVE IT!</h5>
                                            <p class="text">Lightweight yet impactful, they’re crafted to elevate your look from day to night —
                                                effortlessly blending simplicity and sophistication</p>
                                        </div>
                                    </div>
                                    <div class="box_testimonial-item">
                                        <div class="image-item">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-38.jpg')}}" alt="">
                                        </div>
                                        <div class="info-item">
                                            <a href="product-default.html" class="link text-caption text-line-clamp-1 fw-medium">Organically Shaped
                                                Heart
                                                Hoop...</a>
                                            <p class="fw-medium">$2,499.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 2 -->
                            <div class="swiper-slide">
                                <div class="box_testimonial--V02 wow fadeInLeft" data-wow-delay="0.1s">
                                    <div class="box_testimonial-content">
                                        <div class="tes-head">
                                            <ul class="rate-wrap">
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                            </ul>
                                            <div class="author-info">
                                                <p class="name">Mas Shin</p>
                                                <p class="verify">

                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g>
                                                            <path
                                                                d="M7 14C10.866 14 14 10.866 14 7C14 3.13401 10.866 0 7 0C3.13401 0 0 3.13401 0 7C0 10.866 3.13401 14 7 14Z"
                                                                fill="#48B02C" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M5.30268 8.96231L10.2357 4.02924C10.306 3.95923 10.4011 3.91992 10.5003 3.91992C10.5995 3.91992 10.6946 3.95923 10.7649 4.02924L11.2444 4.50877C11.3144 4.57902 11.3537 4.67416 11.3537 4.77334C11.3537 4.87251 11.3144 4.96765 11.2444 5.0379L6.30583 9.97097C6.23582 10.0393 6.14186 10.0776 6.04402 10.0776C5.94618 10.0776 5.85222 10.0393 5.78221 9.97097L5.30268 9.49145C5.23267 9.42119 5.19336 9.32606 5.19336 9.22688C5.19336 9.1277 5.23267 9.03256 5.30268 8.96231Z"
                                                                fill="white" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M3.76447 5.95293L6.7684 8.96238C6.83841 9.03263 6.87772 9.12776 6.87772 9.22694C6.87772 9.32612 6.83841 9.42126 6.7684 9.49151L6.29439 9.96553C6.22413 10.0355 6.129 10.0748 6.02982 10.0748C5.93064 10.0748 5.8355 10.0355 5.76525 9.96553L2.7558 6.96159C2.68579 6.89134 2.64648 6.7962 2.64648 6.69702C2.64648 6.59784 2.68579 6.50271 2.7558 6.43246L3.23533 5.95844C3.30558 5.88843 3.40072 5.84912 3.4999 5.84912C3.59908 5.84912 3.69421 5.88292 3.76447 5.95293Z"
                                                                fill="white" />
                                                        </g>
                                                    </svg>

                                                    Verified
                                                </p>
                                            </div>
                                        </div>
                                        <div class="tes-text">
                                            <h5>RECOMMEND!</h5>
                                            <p class="text">
                                                The quality of the jewelry exceeded my expectations. Each piece feels premium and beautifully crafted,
                                                and the designs are incredibly stylish. I’m absolutely obsessed with my new collection!
                                            </p>
                                        </div>
                                    </div>
                                    <div class="box_testimonial-item">
                                        <div class="image-item">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-39.jpg')}}" alt="">
                                        </div>
                                        <div class="info-item">
                                            <a href="product-default.html" class="link text-caption text-line-clamp-1 fw-medium">Hammered Teardrop
                                                Studs...</a>
                                            <p class="fw-medium">$2,799.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 3 -->
                            <div class="swiper-slide">
                                <div class="box_testimonial--V02 wow fadeInLeft" data-wow-delay="0.2s">
                                    <div class="box_testimonial-content">
                                        <div class="tes-head">
                                            <ul class="rate-wrap">
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                            </ul>
                                            <div class="author-info">
                                                <p class="name">Rose Vo</p>
                                                <p class="verify">

                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g>
                                                            <path
                                                                d="M7 14C10.866 14 14 10.866 14 7C14 3.13401 10.866 0 7 0C3.13401 0 0 3.13401 0 7C0 10.866 3.13401 14 7 14Z"
                                                                fill="#48B02C" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M5.30268 8.96231L10.2357 4.02924C10.306 3.95923 10.4011 3.91992 10.5003 3.91992C10.5995 3.91992 10.6946 3.95923 10.7649 4.02924L11.2444 4.50877C11.3144 4.57902 11.3537 4.67416 11.3537 4.77334C11.3537 4.87251 11.3144 4.96765 11.2444 5.0379L6.30583 9.97097C6.23582 10.0393 6.14186 10.0776 6.04402 10.0776C5.94618 10.0776 5.85222 10.0393 5.78221 9.97097L5.30268 9.49145C5.23267 9.42119 5.19336 9.32606 5.19336 9.22688C5.19336 9.1277 5.23267 9.03256 5.30268 8.96231Z"
                                                                fill="white" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M3.76447 5.95293L6.7684 8.96238C6.83841 9.03263 6.87772 9.12776 6.87772 9.22694C6.87772 9.32612 6.83841 9.42126 6.7684 9.49151L6.29439 9.96553C6.22413 10.0355 6.129 10.0748 6.02982 10.0748C5.93064 10.0748 5.8355 10.0355 5.76525 9.96553L2.7558 6.96159C2.68579 6.89134 2.64648 6.7962 2.64648 6.69702C2.64648 6.59784 2.68579 6.50271 2.7558 6.43246L3.23533 5.95844C3.30558 5.88843 3.40072 5.84912 3.4999 5.84912C3.59908 5.84912 3.69421 5.88292 3.76447 5.95293Z"
                                                                fill="white" />
                                                        </g>
                                                    </svg>

                                                    Verified
                                                </p>
                                            </div>
                                        </div>
                                        <div class="tes-text">
                                            <h5>RECOMMEND!</h5>
                                            <p class="text">
                                                I was blown away by the craftsmanship of these jewelry pieces. Every item feels luxurious and the
                                                modern designs are simply stunning
                                            </p>
                                        </div>
                                    </div>
                                    <div class="box_testimonial-item">
                                        <div class="image-item">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-37.jpg')}}" alt="">
                                        </div>
                                        <div class="info-item">
                                            <a href="product-default.html" class="link text-caption text-line-clamp-1 fw-medium">Sculpted Pearl Drop
                                                Earrings</a>
                                            <p class="fw-medium">$3,299.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 4 -->
                            <div class="swiper-slide">
                                <div class="box_testimonial--V02 wow fadeInLeft" data-wow-delay="0.3s">
                                    <div class="box_testimonial-content">
                                        <div class="tes-head">
                                            <ul class="rate-wrap">
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                            </ul>
                                            <div class="author-info">
                                                <p class="name">David Ngo</p>
                                                <p class="verify">

                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g>
                                                            <path
                                                                d="M7 14C10.866 14 14 10.866 14 7C14 3.13401 10.866 0 7 0C3.13401 0 0 3.13401 0 7C0 10.866 3.13401 14 7 14Z"
                                                                fill="#48B02C" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M5.30268 8.96231L10.2357 4.02924C10.306 3.95923 10.4011 3.91992 10.5003 3.91992C10.5995 3.91992 10.6946 3.95923 10.7649 4.02924L11.2444 4.50877C11.3144 4.57902 11.3537 4.67416 11.3537 4.77334C11.3537 4.87251 11.3144 4.96765 11.2444 5.0379L6.30583 9.97097C6.23582 10.0393 6.14186 10.0776 6.04402 10.0776C5.94618 10.0776 5.85222 10.0393 5.78221 9.97097L5.30268 9.49145C5.23267 9.42119 5.19336 9.32606 5.19336 9.22688C5.19336 9.1277 5.23267 9.03256 5.30268 8.96231Z"
                                                                fill="white" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M3.76447 5.95293L6.7684 8.96238C6.83841 9.03263 6.87772 9.12776 6.87772 9.22694C6.87772 9.32612 6.83841 9.42126 6.7684 9.49151L6.29439 9.96553C6.22413 10.0355 6.129 10.0748 6.02982 10.0748C5.93064 10.0748 5.8355 10.0355 5.76525 9.96553L2.7558 6.96159C2.68579 6.89134 2.64648 6.7962 2.64648 6.69702C2.64648 6.59784 2.68579 6.50271 2.7558 6.43246L3.23533 5.95844C3.30558 5.88843 3.40072 5.84912 3.4999 5.84912C3.59908 5.84912 3.69421 5.88292 3.76447 5.95293Z"
                                                                fill="white" />
                                                        </g>
                                                    </svg>

                                                    Verified
                                                </p>
                                            </div>
                                        </div>
                                        <div class="tes-text">
                                            <h5>LOVE IT!</h5>
                                            <p class="text">
                                                These minimalist hoops add the perfect touch of elegance to any outfit. Designed for everyday wear
                                                with a sleek, modern finish
                                            </p>
                                        </div>
                                    </div>
                                    <div class="box_testimonial-item">
                                        <div class="image-item">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-36.jpg')}}" alt="">
                                        </div>
                                        <div class="info-item">
                                            <a href="product-default.html" class="link text-caption text-line-clamp-1 fw-medium">Brushed Metal Cuff
                                                Bracelet</a>
                                            <p class="fw-medium">$1,999.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 5 -->
                            <div class="swiper-slide">
                                <div class="box_testimonial--V02">
                                    <div class="box_testimonial-content">
                                        <div class="tes-head">
                                            <ul class="rate-wrap">
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                                <li><i class="icon-star text-star"></i></li>
                                            </ul>
                                            <div class="author-info">
                                                <p class="name">Vincent P.</p>
                                                <p class="verify">

                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g>
                                                            <path
                                                                d="M7 14C10.866 14 14 10.866 14 7C14 3.13401 10.866 0 7 0C3.13401 0 0 3.13401 0 7C0 10.866 3.13401 14 7 14Z"
                                                                fill="#48B02C" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M5.30268 8.96231L10.2357 4.02924C10.306 3.95923 10.4011 3.91992 10.5003 3.91992C10.5995 3.91992 10.6946 3.95923 10.7649 4.02924L11.2444 4.50877C11.3144 4.57902 11.3537 4.67416 11.3537 4.77334C11.3537 4.87251 11.3144 4.96765 11.2444 5.0379L6.30583 9.97097C6.23582 10.0393 6.14186 10.0776 6.04402 10.0776C5.94618 10.0776 5.85222 10.0393 5.78221 9.97097L5.30268 9.49145C5.23267 9.42119 5.19336 9.32606 5.19336 9.22688C5.19336 9.1277 5.23267 9.03256 5.30268 8.96231Z"
                                                                fill="white" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M3.76447 5.95293L6.7684 8.96238C6.83841 9.03263 6.87772 9.12776 6.87772 9.22694C6.87772 9.32612 6.83841 9.42126 6.7684 9.49151L6.29439 9.96553C6.22413 10.0355 6.129 10.0748 6.02982 10.0748C5.93064 10.0748 5.8355 10.0355 5.76525 9.96553L2.7558 6.96159C2.68579 6.89134 2.64648 6.7962 2.64648 6.69702C2.64648 6.59784 2.68579 6.50271 2.7558 6.43246L3.23533 5.95844C3.30558 5.88843 3.40072 5.84912 3.4999 5.84912C3.59908 5.84912 3.69421 5.88292 3.76447 5.95293Z"
                                                                fill="white" />
                                                        </g>
                                                    </svg>

                                                    Verified
                                                </p>
                                            </div>
                                        </div>
                                        <div class="tes-text">
                                            <h5>LOVE IT!</h5>
                                            <p class="text">The quality of the clothes exceeded my expectations. Every piece feels
                                                premium, and the
                                                designs are so trendy.</p>
                                        </div>
                                    </div>
                                    <div class="box_testimonial-item">
                                        <div class="image-item">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-38.jpg')}}" alt="">
                                        </div>
                                        <div class="info-item">
                                            <a href="product-default.html" class="link text-caption text-line-clamp-1 fw-medium">Organically Shaped
                                                Heart
                                                Hoop...</a>
                                            <p class="fw-medium">$2,499.00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sw-dot-default style-white tf-sw-pagination"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Testimonial -->
        <!-- Footer -->
        @include('frontend.layouts.footer')
        <!-- /Footer -->
    </div>
    <!-- Mobile Menu -->
    <div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
        <span class="icon-close-popup" data-bs-dismiss="offcanvas">
            <i class="icon-close"></i>
        </span>
        <div class="mb-canvas-content">
            <div class="mb-body">
                <div class="mb-content-top">
                    <form class="form-search">
                        <fieldset>
                            <input type="text" placeholder="Search for anything..." class="" name="text" tabindex="0" value="" aria-required="true"
                                required="">
                        </fieldset>
                        <button type="submit" class="link"><i class="icon icon-search"></i></button>
                    </form>
                    <ul class="nav-ul-mb" id="wrapper-menu-navigation">
                        <li class="nav-mb-item">
                            <a href="#dropdown-menu-home" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="true"
                                aria-controls="dropdown-menu-home">
                                <span>Home</span>
                                <span class="btn-open-sub"></span>
                            </a>
                            <div id="dropdown-menu-home" class="collapse">
                                <ul class="sub-nav-menu">
                                    <li><a href="index.html" class="sub-nav-link">Home 1 <span class="demo-label">Hot</span></a></li>
                                    <li><a href="home-2.html" class="sub-nav-link">Home 2 <span class="demo-label">Hot</span></a></li>
                                    <li><a href="home-3.html" class="sub-nav-link">Home 3</a></li>
                                    <li><a href="home-4.html" class="sub-nav-link">Home 4</a></li>
                                    <li><a href="home-5.html" class="sub-nav-link">Home 5 <span class="demo-label type-new">New</span></a></li>
                                    <li><a href="home-6.html" class="sub-nav-link">Home 6 <span class="demo-label type-new">New</span></a></li>
                                </ul>
                            </div>

                        </li>
                        <li class="nav-mb-item">
                            <a href="#dropdown-menu-shop" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="true"
                                aria-controls="dropdown-menu-shop">
                                <span>Shop</span>
                                <span class="btn-open-sub"></span>
                            </a>
                            <div id="dropdown-menu-shop" class="collapse">
                                <ul class="sub-nav-menu">
                                    <li>
                                        <a href="#sub-shop-layout" class="sub-nav-link collapsed" data-bs-toggle="collapse" aria-expanded="true"
                                            aria-controls="sub-shop-layout">
                                            <span>Shop Layout</span>
                                            <span class="btn-open-sub"></span>
                                        </a>
                                        <div id="sub-shop-layout" class="collapse">
                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                <li><a href="shop-default.html" class="sub-nav-link">Default</a></li>
                                                <li><a href="shop-left-sidebar.html" class="sub-nav-link">Filter Left Sidebar</a></li>
                                                <li><a href="shop-right-sidebar.html" class="sub-nav-link">Filter Right Sidebar</a></li>
                                                <li><a href="shop-filter-top.html" class="sub-nav-link">Filter Top</a></li>
                                                <li><a href="shop-default.html" class="sub-nav-link">Filter Drawer</a></li>
                                                <li><a href="shop-collection-list.html" class="sub-nav-link">Collection List</a></li>
                                                <li><a href="shop-sub-collection.html" class="sub-nav-link">Sub Collection</a></li>
                                                <li><a href="shop-grid-2-columns.html" class="sub-nav-link">Grid 2 Collumns</a></li>
                                                <li><a href="shop-grid-3-collumns.html" class="sub-nav-link">Grid 3 Collumns </a></li>
                                                <li><a href="shop-grid-4-collumns.html" class="sub-nav-link">Grid 4 Collumns</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="#sub-shop-list" class="sub-nav-link collapsed" data-bs-toggle="collapse" aria-expanded="true"
                                            aria-controls="sub-shop-list">
                                            <span>Shop List</span>
                                            <span class="btn-open-sub"></span>
                                        </a>
                                        <div id="sub-shop-list" class="collapse">
                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                <li><a href="shop-default.html" class="sub-nav-link">Pagination Links</a></li>
                                                <li><a href="shop-load-more-button.html" class="sub-nav-link">Load More Button</a></li>
                                                <li><a href="shop-infinity-scroll.html" class="sub-nav-link">Infinity Scroll</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-mb-item">
                            <a href="#dropdown-menu-product" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="true"
                                aria-controls="dropdown-menu-product">
                                <span>Products</span>
                                <span class="btn-open-sub"></span>
                            </a>
                            <div id="dropdown-menu-product" class="collapse">
                                <ul class="sub-nav-menu">
                                    <li>
                                        <a href="#sub-product-layout" class="sub-nav-link collapsed" data-bs-toggle="collapse" aria-expanded="true"
                                            aria-controls="sub-product-layout">
                                            <span>Product Layouts</span>
                                            <span class="btn-open-sub"></span>
                                        </a>
                                        <div id="sub-product-layout" class="collapse">
                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                <li><a href="product-default.html" class="sub-nav-link">Product Default</a></li>
                                                <li><a href="product-default.html" class="sub-nav-link">Product Style 1</a></li>
                                                <li><a href="product-style-02.html" class="sub-nav-link">Product Style 2</a></li>
                                                <li><a href="product-style-03.html" class="sub-nav-link">Product Style 3</a></li>
                                                <li><a href="product-style-04.html" class="sub-nav-link">Product Style 4 <span
                                                            class="demo-label">Hot</span></a></li>
                                                <li><a href="product-style-05.html" class="sub-nav-link">Product Style 5 <span
                                                            class="demo-label type-trend">Trending</span></a></li>
                                                <li><a href="product-style-04-no-size.html" class="sub-nav-link">Product No Size</a></li>

                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="#sub-product-desc" class="sub-nav-link collapsed" data-bs-toggle="collapse" aria-expanded="true"
                                            aria-controls="sub-product-desc">
                                            <span>Product Description</span>
                                            <span class="btn-open-sub"></span>
                                        </a>
                                        <div id="sub-product-desc" class="collapse">
                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                <li><a href="product-description-side-dropdown.html" class="sub-nav-link">Description Side
                                                        Dropdown</a></li>
                                                <li><a href="product-description-full-accordion.html" class="sub-nav-link">Description Full
                                                        Accordions</a></li>
                                                <li><a href="product-description-side-drawer.html" class="sub-nav-link">Description Side Drawer</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="#sub-product-detail" class="sub-nav-link collapsed" data-bs-toggle="collapse" aria-expanded="true"
                                            aria-controls="sub-product-detail">
                                            <span>Product Details</span>
                                            <span class="btn-open-sub"></span>
                                        </a>
                                        <div id="sub-product-detail" class="collapse">
                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                <li><a href="product-inner-zoom.html" class="sub-nav-link">Product Inner Zoom</a></li>
                                                <li><a href="product-inner-circle-zoom.html" class="sub-nav-link">Product Inner Circle Zoom</a></li>
                                                <li><a href="product-no-zoom.html" class="sub-nav-link">Product No Zoom</a></li>
                                                <li><a href="product-video.html" class="sub-nav-link">Product Video</a></li>
                                                <li><a href="product-3d.html" class="sub-nav-link">Product 3D/AR</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="#sub-product-feature" class="sub-nav-link collapsed" data-bs-toggle="collapse" aria-expanded="true"
                                            aria-controls="sub-product-feature">
                                            <span>Product Features</span>
                                            <span class="btn-open-sub"></span>
                                        </a>
                                        <div id="sub-product-feature" class="collapse">
                                            <ul class="sub-nav-menu sub-menu-level-2">
                                                <li><a href="product-pickup-available.html" class="sub-nav-link">Pickup Available</a></li>
                                                <li><a href="product-swatch-image.html" class="sub-nav-link">Swatch Image</a></li>
                                                <li><a href="product-together.html" class="sub-nav-link">Buy Together <span
                                                            class="demo-label type-new">New</span></a></li>
                                                <li><a href="product-style-04.html" class="sub-nav-link">Size Guide</a></li>
                                                <li><a href="product-engrave-option.html" class="sub-nav-link">Engrave Option</a></li>
                                            </ul>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                        </li>
                        <li class="nav-mb-item">
                            <a href="#dropdown-menu-pages" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="true"
                                aria-controls="dropdown-menu-pages">
                                <span>Pages</span>
                                <span class="btn-open-sub"></span>
                            </a>
                            <div id="dropdown-menu-pages" class="collapse">
                                <ul class="sub-nav-menu">
                                    <li><a href="about-us.html" class="sub-nav-link">About Us</a></li>
                                    <li><a href="contact-us.html" class="sub-nav-link">Contact Us</a></li>
                                    <li><a href="our-store.html" class="sub-nav-link">Store Location</a></li>
                                    <li><a href="account-page.html" class="sub-nav-link">My Account</a></li>
                                    <li><a href="faq.html" class="sub-nav-link">FAQ</a></li>
                                    <li><a href="shop-cart.html" class="sub-nav-link">Cart Drawer </a></li>
                                    <li><a href="before-you-leave.html" class="sub-nav-link">Before You Leave</a></li>
                                    <li><a href="product-popup.html" class="sub-nav-link">Products Popup</a></li>
                                    <li><a href="newspaper-popup.html" class="sub-nav-link">Newspaper Popup</a></li>
                                    <li><a href="404.html" class="sub-nav-link">404</a></li>
                                    <li><a href="coming-soon.html" class="sub-nav-link">Coming Soon!</a>
                                    </li>
                                </ul>
                            </div>

                        </li>
                        <li class="nav-mb-item">
                            <a href="#dropdown-menu-blog" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="true"
                                aria-controls="dropdown-menu-blog">
                                <span>Blog</span>
                                <span class="btn-open-sub"></span>
                            </a>
                            <div id="dropdown-menu-blog" class="collapse">
                                <ul class="sub-nav-menu">
                                    <li><a href="blog-list-style-1.html" class="sub-nav-link">Blog List Style 1</a></li>
                                    <li><a href="blog-list-style-2.html" class="sub-nav-link">Blog List Style 2</a></li>
                                    <li><a href="blog-single.html" class="sub-nav-link">Single Post</a></li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-mb-item">
                            <a href="https://themeforest.net/user/themesflat" class="mb-menu-link">Buy Theme</a>
                        </li>
                    </ul>
                </div>
                <div class="mb-other-content">
                    <div class="group-icon">
                        <a href="wishlist.html" class="site-nav-icon">
                            <i class="icon icon-hearth"></i>
                            Wishlist
                        </a>
                        <p data-bs-dismiss="offcanvas">
                            <a href="#log" data-bs-toggle="modal" class="site-nav-icon">
                                <i class="icon icon-user"></i>
                                Login
                            </a>
                        </p>
                    </div>
                    <div class="mb-notice">
                        <a href="contact-us.html" class="text-need">Need Help?</a>
                    </div>
                    <ul class="mb-info">
                        <li>
                            <p>Address:
                                <a href="https://www.google.com/maps?q=123+Yarran+St,+Punchbowl,+NSW+2196,+Australia" class="fw-medium"
                                    target="_blank">
                                    123 Yarran st, Punchbowl, NSW 2196, Australia
                                </a>
                            </p>
                        </li>
                        <li>
                            Email:
                            <a href="mailto:hello@vemus.com" class="fw-medium">hello@vemus.com</a>
                        </li>
                        <li>
                            Phone:
                            <a href="tel:6483441233" class="fw-medium">(64) 8344 1233</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mb-bottom">
                <div class="bottom-bar-language">
                    <div class="tf-currencies">
                        <select class="tf-dropdown-select style-default type-currencies">
                            <option selected>USD ($)</option>
                            <option>EUR (€)</option>
                            <option>EUR (€)</option>
                            <option>VND (₫)</option>
                        </select>
                    </div>
                    <div class="tf-languages">
                        <select class="tf-dropdown-select style-default type-languages">
                            <option>English</option>
                            <option>العربية</option>
                            <option>简体中文</option>
                            <option>اردو</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Mobile Menu -->
    <!-- Login -->
    <div class="modal modalCentered fade modal-log" id="log">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-top">
                    <span class="icon-close-popup" data-bs-dismiss="modal">
                        <i class="icon-close"></i>
                    </span>
                    <h3 class="title fw-normal text-uppercase">login</h3>
                </div>
                <div class="modal-bottom">
                    <form class="form-log">
                        <div class="form-content">
                            <fieldset class="tf-field">
                                <input class="tf-input" type="text" placeholder value="Hello@vemus.com" required>
                                <label class="tf-lable">Username *</label>
                            </fieldset>
                            <fieldset class="tf-field">
                                <input class="tf-input" type="password" placeholder required>
                                <label class="tf-lable">Password *</label>
                            </fieldset>
                        </div>
                        <div class="bottom">
                            <div class="checkbox-wrap">
                                <input id="remember" type="checkbox" class="tf-check">
                                <label for="remember">Remember me</label>
                            </div>
                            <a href="#reset" data-bs-toggle="offcanvas" class="link">
                                Forgot password?
                            </a>
                        </div>
                        <button type="submit" class="btn-submit tf-btn btn-fill-2 w-100">
                            LOG IN
                        </button>
                    </form>
                    <div class="other-login">
                        <a href="#" class="tf-btn btn-fill-3 ic-abs w-100 fw-medium">
                            <span class="icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="12" fill="#3B5998" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M15.1163 7.992L13.9867 7.99275C13.101 7.99275 12.9293 8.4135 12.9293 9.03075V10.3927H15.042L14.7667 12.5265H12.9293V18H10.7265V12.5265H8.8845V10.3927H10.7265V8.82C10.7265 6.99375 11.8417 6 13.47 6C14.25 6 14.9205 6.05775 15.1163 6.084V7.992ZM12 0C5.373 0 0 5.37225 0 12C0 18.627 5.373 24 12 24C18.6278 24 24 18.627 24 12C24 5.37225 18.6278 0 12 0Z"
                                        fill="white" />
                                </svg>
                            </span>
                            Log in with Facebook
                        </a>
                        <a href="#" class="tf-btn style-2 ic-abs w-100 fw-medium">
                            <span class="icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g>
                                        <path
                                            d="M23.0938 9.91258L13.3045 9.91211C12.8722 9.91211 12.5218 10.2625 12.5218 10.6947V13.822C12.5218 14.2542 12.8722 14.6046 13.3044 14.6046H18.8172C18.2135 16.1712 17.0869 17.4832 15.6494 18.3168L18 22.386C21.7707 20.2052 24 16.3789 24 12.0955C24 11.4857 23.9551 11.0497 23.8652 10.5587C23.7968 10.1858 23.473 9.91258 23.0938 9.91258Z"
                                            fill="#167EE6" />
                                        <path
                                            d="M12 19.3037C9.30218 19.3037 6.94699 17.8297 5.68207 15.6484L1.61304 17.9938C3.68374 21.5826 7.56283 23.9994 12 23.9994C14.1768 23.9994 16.2307 23.4133 18 22.3919V22.3863L15.6494 18.3171C14.5742 18.9408 13.3299 19.3037 12 19.3037Z"
                                            fill="#12B347" />
                                        <path
                                            d="M18 22.3932V22.3876L15.6494 18.3184C14.5741 18.9419 13.33 19.3049 12 19.3049V24.0006C14.1767 24.0006 16.2308 23.4145 18 22.3932Z"
                                            fill="#0F993E" />
                                        <path
                                            d="M4.69566 12.0003C4.69566 10.6705 5.05856 9.42637 5.68205 8.3512L1.61302 6.00586C0.586031 7.76962 0 9.81797 0 12.0003C0 14.1826 0.586031 16.2309 1.61302 17.9947L5.68205 15.6494C5.05856 14.5742 4.69566 13.3301 4.69566 12.0003Z"
                                            fill="#FFD500" />
                                        <path
                                            d="M12 4.69566C13.7593 4.69566 15.3753 5.32078 16.6375 6.36061C16.9489 6.61711 17.4014 6.59859 17.6867 6.31336L19.9024 4.09758C20.2261 3.77395 20.203 3.24422 19.8573 2.94431C17.7425 1.10967 14.991 0 12 0C7.56283 0 3.68374 2.41673 1.61304 6.00558L5.68207 8.35092C6.94699 6.16969 9.30218 4.69566 12 4.69566Z"
                                            fill="#FF4B26" />
                                        <path
                                            d="M16.6374 6.36061C16.9488 6.61711 17.4015 6.59859 17.6866 6.31336L19.9024 4.09758C20.226 3.77395 20.2029 3.24422 19.8573 2.94431C17.7425 1.10962 14.991 0 12 0V4.69566C13.7592 4.69566 15.3752 5.32078 16.6374 6.36061Z"
                                            fill="#D93F21" />
                                    </g>
                                </svg>
                            </span>
                            Log in with Google
                        </a>
                    </div>
                    <div class="text-center">
                        <a href="#register" data-bs-toggle="modal" class="tf-btn-line">
                            New customer? Create your account
                            <i class="icon-arrow-top-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- /Login -->
    <!-- Register -->
    <div class="modal modalCentered fade modal-log" id="register">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-top">
                    <span class="icon-close-popup" data-bs-dismiss="modal">
                        <i class="icon-close"></i>
                    </span>
                    <h3 class="title fw-normal text-uppercase">create account</h3>
                </div>
                <div class="modal-bottom">
                    <form class="form-log">
                        <div class="form-content">
                            <fieldset class="tf-field">
                                <input class="tf-input" type="text" placeholder value="Hello@vemus.com" required>
                                <label class="tf-lable">First name *</label>
                            </fieldset>
                            <fieldset class="tf-field">
                                <input class="tf-input" type="text" placeholder required>
                                <label class="tf-lable">Last name *</label>
                            </fieldset>
                            <fieldset class="tf-field">
                                <input class="tf-input" type="email" placeholder required>
                                <label class="tf-lable">Email *</label>
                            </fieldset>
                            <fieldset class="tf-field">
                                <input class="tf-input" type="password" placeholder required>
                                <label class="tf-lable">Password *</label>
                            </fieldset>
                        </div>
                        <div class="bottom">
                            <div class="checkbox-wrap align-items-start">
                                <input id="confirm" type="checkbox" class="tf-check flex-shrink-0">
                                <label for="confirm">
                                    Yes, sign me up for the Vemus Newsletter. I confirm I am over 16 years old. I would
                                    like to receive digital
                                    communications (email and SMS) from Vemus about Vemus products and exclusive offers.
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn-submit tf-btn btn-fill-2 w-100">
                            LOG IN
                        </button>
                    </form>
                    <div class="other-login">
                        <a href="#" class="tf-btn btn-fill-3 ic-abs w-100 fw-medium">
                            <span class="icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="12" fill="#3B5998" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M15.1163 7.992L13.9867 7.99275C13.101 7.99275 12.9293 8.4135 12.9293 9.03075V10.3927H15.042L14.7667 12.5265H12.9293V18H10.7265V12.5265H8.8845V10.3927H10.7265V8.82C10.7265 6.99375 11.8417 6 13.47 6C14.25 6 14.9205 6.05775 15.1163 6.084V7.992ZM12 0C5.373 0 0 5.37225 0 12C0 18.627 5.373 24 12 24C18.6278 24 24 18.627 24 12C24 5.37225 18.6278 0 12 0Z"
                                        fill="white" />
                                </svg>
                            </span>
                            Log in with Facebook
                        </a>
                        <a href="#" class="tf-btn style-2 ic-abs w-100 fw-medium">
                            <span class="icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g>
                                        <path
                                            d="M23.0938 9.91258L13.3045 9.91211C12.8722 9.91211 12.5218 10.2625 12.5218 10.6947V13.822C12.5218 14.2542 12.8722 14.6046 13.3044 14.6046H18.8172C18.2135 16.1712 17.0869 17.4832 15.6494 18.3168L18 22.386C21.7707 20.2052 24 16.3789 24 12.0955C24 11.4857 23.9551 11.0497 23.8652 10.5587C23.7968 10.1858 23.473 9.91258 23.0938 9.91258Z"
                                            fill="#167EE6" />
                                        <path
                                            d="M12 19.3037C9.30218 19.3037 6.94699 17.8297 5.68207 15.6484L1.61304 17.9938C3.68374 21.5826 7.56283 23.9994 12 23.9994C14.1768 23.9994 16.2307 23.4133 18 22.3919V22.3863L15.6494 18.3171C14.5742 18.9408 13.3299 19.3037 12 19.3037Z"
                                            fill="#12B347" />
                                        <path
                                            d="M18 22.3932V22.3876L15.6494 18.3184C14.5741 18.9419 13.33 19.3049 12 19.3049V24.0006C14.1767 24.0006 16.2308 23.4145 18 22.3932Z"
                                            fill="#0F993E" />
                                        <path
                                            d="M4.69566 12.0003C4.69566 10.6705 5.05856 9.42637 5.68205 8.3512L1.61302 6.00586C0.586031 7.76962 0 9.81797 0 12.0003C0 14.1826 0.586031 16.2309 1.61302 17.9947L5.68205 15.6494C5.05856 14.5742 4.69566 13.3301 4.69566 12.0003Z"
                                            fill="#FFD500" />
                                        <path
                                            d="M12 4.69566C13.7593 4.69566 15.3753 5.32078 16.6375 6.36061C16.9489 6.61711 17.4014 6.59859 17.6867 6.31336L19.9024 4.09758C20.2261 3.77395 20.203 3.24422 19.8573 2.94431C17.7425 1.10967 14.991 0 12 0C7.56283 0 3.68374 2.41673 1.61304 6.00558L5.68207 8.35092C6.94699 6.16969 9.30218 4.69566 12 4.69566Z"
                                            fill="#FF4B26" />
                                        <path
                                            d="M16.6374 6.36061C16.9488 6.61711 17.4015 6.59859 17.6866 6.31336L19.9024 4.09758C20.226 3.77395 20.2029 3.24422 19.8573 2.94431C17.7425 1.10962 14.991 0 12 0V4.69566C13.7592 4.69566 15.3752 5.32078 16.6374 6.36061Z"
                                            fill="#D93F21" />
                                    </g>
                                </svg>
                            </span>
                            Log in with Google
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Register -->
    <!-- Reset Password -->
    <div class="offcanvas offcanvas-end canvas-sidebar" id="reset">
        <div class="canvas-header">
            <h3 class="title fw-normal text-uppercase">Reset password</h3>
            <span class="icon-close link icon-close-popup" data-bs-dismiss="offcanvas"></span>
        </div>
        <div class="canvas-body">
            <p class="sub-title text-main-4">Please enter your registered email address to receive an email to reset
                your password</p>
            <form class="form-reset">
                <div class="form-content">
                    <fieldset class="tf-field">
                        <input class="tf-input" type="text" placeholder required>
                        <label class="tf-lable">First name *</label>
                    </fieldset>
                </div>
                <button type="submit" class="tf-btn btn-fill w-100 fw-medium animate-btn">
                    SUBMIT
                </button>
            </form>
        </div>
    </div>
    <!-- /Reset Password -->
    <!-- Shopping Cart -->
    <div class="offcanvas offcanvas-end popup-shopping-cart" id="shoppingCart">
        <div class="canvas-wrapper">
            <div class="canvas-header">
                <h3 class="title fw-normal text-uppercase">shopping cart</h3>
                <span class="icon-close link icon-close-popup" data-bs-dismiss="offcanvas"></span>
            </div>
            <div class="wrap list-file-delete">
                <div class="tf-mini-cart-threshold">
                    <h6 class="text fw-normal text-uppercase">Spend <span class="fw-medium">$100</span> more to get
                        <span class="fw-medium">Free
                            Shipping</span>
                    </h6>
                    <div class="tf-progress-bar tf-progress-ship">
                        <div class="value" style="width: 0%;" data-progress="75">
                            <i class="icon icon-delivery"></i>
                        </div>
                    </div>
                    <div class="tf-number-count">
                        <p class="text-uppercase"><span class="prd-count">4</span> products</p>

                        <a href="javascript:void(0)" class="tf-btn-line style-line-2 clear-file-delete">
                            <span class="text-caption">
                                Empty cart
                            </span>
                        </a>
                    </div>
                </div>
                <div class="tf-mini-cart-wrap">
                    <div class="tf-mini-cart-main">
                        <div class="tf-mini-cart-sroll">
                            <ul class="tf-mini-cart-items">
                                <li class="tf-mini-cart-item file-delete">
                                    <div class="tf-mini-cart-image">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-24.jpg')}}" alt="">
                                    </div>
                                    <div class="tf-mini-cart-info">
                                        <a href="product-default.html" class="prd-name link">
                                            Crystal Birthstone Eternity Circle Charm
                                        </a>
                                        <p class="type-select text-main-4">
                                            Rose Gold / 50
                                        </p>
                                        <div class="prd-quantity">
                                            <p class="text-caption">
                                                Qty:
                                            </p>
                                            <div class="wg-quantity style-2">
                                                <button class="btn-quantity minus-quantity"><i class="icon-minus"></i></button>
                                                <input class="quantity-product" type="text" name="number" value="1">
                                                <button class="btn-quantity plus-quantity"><i class="icon-plus"></i></button>
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" class="tf-btn-line style-line-2 remove">
                                            <span class="text-caption">
                                                Remove
                                            </span>
                                        </a>
                                    </div>
                                    <p class="tf-mini-card-price h6 fw-normal">
                                        $130.00
                                    </p>
                                </li>
                                <li class="tf-mini-cart-item file-delete">
                                    <div class="tf-mini-cart-image">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-26.jpg')}}" alt="">
                                    </div>
                                    <div class="tf-mini-cart-info">
                                        <a href="product-default.html" class="prd-name link">
                                            Ball Bracelet
                                        </a>
                                        <p class="type-select text-main-4">
                                            Rose Gold / 50
                                        </p>
                                        <div class="prd-quantity">
                                            <p class="text-caption">
                                                Qty:
                                            </p>
                                            <div class="wg-quantity style-2">
                                                <button class="btn-quantity minus-quantity"><i class="icon-minus"></i></button>
                                                <input class="quantity-product" type="text" name="number" value="1">
                                                <button class="btn-quantity plus-quantity"><i class="icon-plus"></i></button>
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" class="tf-btn-line style-line-2 remove">
                                            <span class="text-caption">
                                                Remove
                                            </span>
                                        </a>
                                    </div>
                                    <p class="tf-mini-card-price h6 fw-normal">
                                        $150.00
                                    </p>
                                </li>
                                <li class="tf-mini-cart-item file-delete">
                                    <div class="tf-mini-cart-image">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" alt="">
                                    </div>
                                    <div class="tf-mini-cart-info">
                                        <a href="product-default.html" class="prd-name link">
                                            Engagement Ring in 18k Yellow Gold
                                        </a>
                                        <p class="type-select text-main-4">
                                            Rose Gold / 50
                                        </p>
                                        <div class="prd-quantity">
                                            <p class="text-caption">
                                                Qty:
                                            </p>
                                            <div class="wg-quantity style-2">
                                                <button class="btn-quantity minus-quantity"><i class="icon-minus"></i></button>
                                                <input class="quantity-product" type="text" name="number" value="1">
                                                <button class="btn-quantity plus-quantity"><i class="icon-plus"></i></button>
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" class="tf-btn-line style-line-2 remove">
                                            <span class="text-caption">
                                                Remove
                                            </span>
                                        </a>
                                    </div>
                                    <p class="tf-mini-card-price h6 fw-normal">
                                        $130.00
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tf-mini-cart-bottom">
                        <div class="tf-mini-cart-tool">
                            <div class="tf-mini-cart-tool-btn btn-add-gift">
                                <i class="icon icon-box"></i>
                                <p class="text-caption">Add gift wrap</p>
                            </div>
                            <div class="tf-mini-cart-tool-btn btn-add-note">
                                <i class="icon icon-note"></i>
                                <p class="text-caption">Order note</p>
                            </div>
                            <div class="tf-mini-cart-tool-btn btn-estimate-shipping">
                                <i class="icon icon-delivery-3"></i>
                                <p class="text-caption">Shipping</p>
                            </div>
                        </div>
                        <div class="tf-mini-cart-bottom-wrap">
                            <div class="tf-cart-totals-discounts">
                                <h6 class="tf-cart-total-text fw-normal text-uppercase">total:</h6>
                                <div class="tf-totals-total-value h6 fw-normal">$390.00</div>
                            </div>
                            <div class="tf-mini-cart-view-checkout">
                                <a href="shop-cart.html" class="tf-btn w-100 style-2">
                                    <span class="fw-medium">
                                        GO TO CART
                                    </span>
                                </a>
                                <a href="checkout.html" class="tf-btn btn-fill animate-btn w-100">
                                    <span class="fw-medium">
                                        CHECKOUT
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="tf-mini-cart-tool-openable add-gift">
                        <div class="overlay tf-mini-cart-tool-close"></div>
                        <form action="#" class="tf-mini-cart-tool-content">
                            <div class="tf-mini-cart-tool-text h5 fw-normal text-uppercase">Add gift wrap</div>
                            <div class="tf-mini-cart-tool-text1">The product will be wrapped carefully.
                                Fee is only <span class="text text-main">$10.00</span>. Do you want a
                                gift wrap?</div>
                            <div class="tf-cart-tool-btns">
                                <button class="subscribe-button tf-btn w-100 btn-fill animate-btn" type="submit">
                                    Add a Gift Wrap
                                </button>
                                <button type="button" class="tf-btn w-100 tf-mini-cart-tool-close">Cancel</button>
                            </div>
                        </form>
                    </div>
                    <div class="tf-mini-cart-tool-openable add-note">
                        <div class="overlay tf-mini-cart-tool-close"></div>
                        <form action="#" class="tf-mini-cart-tool-content style-border">
                            <label for="Cart-note" class="tf-mini-cart-tool-text h5 fw-normal text-uppercase">
                                Order note
                            </label>
                            <textarea name="note" id="Cart-note" placeholder="Instruction for seller..." class="d-flex"></textarea>
                            <div class="tf-cart-tool-btns">
                                <button class="subscribe-button tf-btn w-100 btn-fill animate-btn" type="submit">
                                    Save
                                </button>
                                <button type="button" class="tf-btn w-100 tf-mini-cart-tool-close">Close</button>
                            </div>
                        </form>
                    </div>
                    <div class="tf-mini-cart-tool-openable estimate-shipping">
                        <div class="overlay tf-mini-cart-tool-close"></div>
                        <form id="shipping-form" class="tf-mini-cart-tool-content style-border">
                            <div class="tf-mini-cart-tool-text h5 fw-normal text-uppercase">Shipping estimates</div>
                            <div class="field">
                                <p class="text-sm">Country</p>
                                <div class="tf-select">
                                    <select class="w-100" id="shipping-country-form" name="address[country]" data-default="">
                                        <option value="Australia"
                                            data-provinces='[["Australian Capital Territory","Australian Capital Territory"],["New South Wales","New South Wales"],["Northern Territory","Northern Territory"],["Queensland","Queensland"],["South Australia","South Australia"],["Tasmania","Tasmania"],["Victoria","Victoria"],["Western Australia","Western Australia"]]'>
                                            Australia</option>
                                        <option value="Austria" data-provinces='[]'>Austria</option>
                                        <option value="Belgium" data-provinces='[]'>Belgium</option>
                                        <option value="Canada" data-provinces='[["Ontario","Ontario"],["Quebec","Quebec"]]'>Canada
                                        </option>
                                        <option value="Czech Republic" data-provinces='[]'>Czechia</option>
                                        <option value="Denmark" data-provinces='[]'>Denmark</option>
                                        <option value="Finland" data-provinces='[]'>Finland</option>
                                        <option value="France" data-provinces='[]'>France</option>
                                        <option value="Germany" data-provinces='[]'>Germany</option>
                                        <option selected value="United States"
                                            data-provinces='[["Alabama","Alabama"],["California","California"],["Florida","Florida"]]'>
                                            United States</option>
                                        <option value="United Kingdom"
                                            data-provinces='[["England","England"],["Scotland","Scotland"],["Wales","Wales"],["Northern Ireland","Northern Ireland"]]'>
                                            United Kingdom</option>
                                        <option value="India" data-provinces='[]'>India</option>
                                        <option value="Japan" data-provinces='[]'>Japan</option>
                                        <option value="Mexico" data-provinces='[]'>Mexico</option>
                                        <option value="South Korea" data-provinces='[]'>South Korea</option>
                                        <option value="Spain" data-provinces='[]'>Spain</option>
                                        <option value="Italy" data-provinces='[]'>Italy</option>
                                        <option value="Vietnam"
                                            data-provinces='[["Ha Noi","Ha Noi"],["Da Nang","Da Nang"],["Ho Chi Minh","Ho Chi Minh"]]'>
                                            Vietnam</option>
                                    </select>
                                </div>
                            </div>
                            <div class="field">
                                <p class="text-sm">State/Province</p>
                                <div class="tf-select">
                                    <select id="shipping-province-form" name="address[province]" data-default=""></select>
                                </div>
                            </div>
                            <div class="field">
                                <p class="text-sm">Zipcode</p>
                                <input type="text" data-opend-focus placeholder="41000" id="zipcode" name="address[zip]" value="">
                            </div>
                            <div id="zipcode-message" class="error" style="display: none;">
                                We found one shipping rate available for undefined.
                            </div>
                            <div id="zipcode-success" class="success" style="display: none;">
                                <p>We found one shipping rate available for your address:</p>
                                <p class="standard">Standard at <span>$0.00</span> USD</p>
                            </div>
                            <div class="tf-cart-tool-btns">
                                <button class="tf-btn w-100 btn-fill animate-btn" type="submit">
                                    Estimate
                                </button>
                                <div class="tf-mini-cart-tool-primary tf-btn btn-out-line-dark2 w-100 tf-mini-cart-tool-close">
                                    Close</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Shopping Cart -->
    <!-- Quick View -->
    <div class="modal modalCentered fade modal-quick-view" id="quickView">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                <div class="tf-product-media-wrap tf-btn-swiper-item">
                    <div dir="ltr" class="swiper tf-single-slide">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" data-color="gold">
                                <div class="item">
                                    <img class="lazyload" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/detail/prd-detail-1.jpg')}}"
                                        src="{{URL::asset('frontend/vemus-package/vemus/images/products/detail/prd-detail-1.jpg')}}" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide" data-color="rose">
                                <div class="item">
                                    <img class="lazyload" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/detail/prd-detail-4.jpg')}}"
                                        src="{{URL::asset('frontend/vemus-package/vemus/images/products/detail/prd-detail-4.jpg')}}" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide" data-color="titanium">
                                <div class="item">
                                    <img class="lazyload" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/detail/prd-detail-7.jpg')}}"
                                        src="{{URL::asset('frontend/vemus-package/vemus/images/products/detail/prd-detail-7.jpg')}}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="nav-swiper-group style-2">
                            <div class=" nav-thumbs thumbs-prev single-slide-prev">
                                <span class="fw-normal">PRE</span>
                            </div>
                            <span class="text-main">/</span>
                            <div class=" nav-thumbs thumbs-next single-slide-next">
                                <span class="fw-normal">NEXT</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tf-product-info-wrap">
                    <div class="tf-product-info-inner tf-product-info-list">
                        <div class="tf-product-info-heading">
                            <a href="product-default.html" class="product-info-name h4 fw-normal text-uppercase link">
                                engagement ring in 18k yellow gold
                            </a>
                            <div class="product-info-price">
                                <div class="price-wrap">
                                    <span class="price-new price-on-sale h4">$2,499.00</span>
                                    <span class="price-old compare-at-price fw-normal h6">$2,899.00</span>
                                    <p class="badges-on-sale">
                                        <i class="icon-tag"></i>
                                        <span class="number-sale" data-person-sale="30">
                                            30% OFF
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <p class="product-infor-sub text-main-4">
                                Lorem ipsum dolor sit amet nec etiamconsectetur. Egestas cursus a maecenas massa facilisi adipiscing dolor iaculis. In
                                mattis nec morbi.
                            </p>
                        </div>
                        <div class="tf-product-info-variant">
                            <div class="variant-picker-item variant-color">
                                <div class="variant-picker-label h6 fw-normal">
                                    Material:
                                    <span class="variant-picker-label-value value-currentColor">gold</span>
                                </div>
                                <div class="variant-picker-values">
                                    <div class="hover-tooltip color-btn style-image-square" data-color="gold" data-price="2,499.00">
                                        <span class="check-color">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/material/yellow.jpg')}}" alt="">
                                        </span>
                                        <span class="tooltip">Gold</span>
                                    </div>
                                    <div class="hover-tooltip color-btn style-image-square" data-color="rose" data-price="2,499.00">
                                        <span class="check-color">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/material/pink.jpg')}}" alt="">
                                        </span>
                                        <span class="tooltip">Rose</span>
                                    </div>
                                    <div class="hover-tooltip color-btn style-image-square" data-color="titanium" data-price="2,499.00">
                                        <span class="check-color">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/material/gray.jpg')}}" alt="">
                                        </span>
                                        <span class="tooltip">Titanium</span>
                                    </div>
                                </div>
                            </div>
                            <div class="variant-picker-item variant-size">
                                <div class="variant-picker-label h6 fw-normal">
                                    Size:
                                    <span class="variant-picker-label-value value-currentSize">48</span>
                                </div>
                                <div class="variant-picker-values">
                                    <div class="btn-group">
                                        <span class="size-btn active" data-size="48" data-price="2,499.00">48</span>
                                        <span class="size-btn" data-size="50" data-price="999.00">50</span>
                                        <span class="size-btn" data-size="52" data-price="1,999.00">52</span>
                                        <span class="size-btn" data-size="54" data-price="2,199.00">54</span>
                                    </div>
                                </div>
                            </div>
                            <div class="variant-picker-item">
                                <div class="variant-picker-label h6 fw-normal">Quantity</div>
                                <div class="variant-picker-values">
                                    <div class="wg-quantity">
                                        <button class="btn-quantity btn-decrease"><i class="icon-minus"></i></button>
                                        <input class="quantity-product" type="text" name="number" value="1">
                                        <button class="btn-quantity btn-increase"><i class="icon-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tf-product-total-quantity">
                            <div class="group-btn">
                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="tf-btn btn-fill-2 text-uppercase fw-medium animate-btn">

                                    add to bag
                                    <i class="icon-minus d-none d-sm-block"></i>
                                    <span class="price-add d-none d-sm-block">$2,499.00</span>
                                </a>
                                <div class="group-btn-action">
                                    <a href="javascript:void(0);" class="tf-btn-icon hover-tooltip btn-add-wishlist">
                                        <span class="icon icon-heart-2"></span>
                                        <span class="tooltip">Add to Wishlist</span>
                                    </a>
                                    <a href="#compare" data-bs-toggle="modal" aria-controls="compare" class="tf-btn-icon hover-tooltip">
                                        <span class="icon icon-compare"></span>
                                        <span class="tooltip">Compare</span>
                                    </a>
                                </div>
                            </div>
                            <a href="checkout.html" class="tf-btn w-100 text-uppercase fw-medium">
                                buy it now
                            </a>
                        </div>
                        <a href="product-default.html" class="tf-btn-line">
                            <span class="text-body">View full details</span>
                            <i class="icon icon-arrow-top-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Quick View -->
    <!-- Compare -->
    <div class="modal modalCentered fade modal-compare" id="compare">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close-popup" data-bs-dismiss="modal">
                    <i class="icon-close"></i>
                </span>
                <div class="modal-heading">
                    <h3 class="title fw-normal text-uppercase">compare products</h3>
                </div>
                <div class="modal-body main-list-clear">
                    <div class="tf-compare-inner">
                        <div class="tf-compare-list list-empty">
                            <p class="text-empty">Your compare is curently empty</p>
                            <div class="tf-compare-item card_product--V01 file-delete">
                                <div class="card_product-wrapper aspect-ratio-1">
                                    <span class="remove icon-close"></span>
                                    <a href="product-default.html" class="product-img">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-24.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-24.jpg')}}" alt="Image Product"
                                            class="lazyload img-product">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-25.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-25.jpg')}}" alt="Image Product"
                                            class="lazyload img-hover">
                                    </a>
                                </div>
                                <div class="card_product-info text-center">
                                    <a href="product-default.html" class="name-product link text-line-clamp-2">
                                        Crystal Birthstone Eternity Circle Charm
                                    </a>
                                    <div class="price-wrap justify-content-center">
                                        <span class="price-new">$3,370.00</span>
                                        <span class="price-old fw-normal text-caption">$3,899.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="tf-compare-item card_product--V01 file-delete">
                                <div class="card_product-wrapper aspect-ratio-1">
                                    <span class="remove icon-close"></span>
                                    <a href="product-default.html" class="product-img">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-26.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-26.jpg')}}" alt="Image Product"
                                            class="lazyload img-product">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-27.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-27.jpg')}}" alt="Image Product"
                                            class="lazyload img-hover">
                                    </a>
                                </div>
                                <div class="card_product-info text-center">
                                    <a href="product-default.html" class="name-product link text-line-clamp-2">
                                        Ball Bracelet
                                    </a>
                                    <div class="price-wrap justify-content-center">
                                        <span class="price-new">$2,499.00</span>
                                        <span class="price-old fw-normal text-caption">$2,899.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="tf-compare-item card_product--V01 file-delete">
                                <div class="card_product-wrapper aspect-ratio-1">
                                    <span class="remove icon-close"></span>
                                    <a href="product-default.html" class="product-img">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" alt="Image Product"
                                            class="lazyload img-product">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-29.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-29.jpg')}}" alt="Image Product"
                                            class="lazyload img-hover">
                                    </a>
                                </div>
                                <div class="card_product-info text-center">
                                    <a href="product-default.html" class="name-product link text-line-clamp-2">
                                        Engagement Ring in 18k Yellow Gold
                                    </a>
                                    <div class="price-wrap justify-content-center">
                                        <span class="price-new">$2,499.00</span>
                                        <span class="price-old fw-normal text-caption">$2,899.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="tf-compare-item card_product--V01 file-delete">
                                <div class="card_product-wrapper aspect-ratio-1">
                                    <span class="remove icon-close"></span>
                                    <a href="product-default.html" class="product-img">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-34.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-34.jpg')}}" alt="Image Product"
                                            class="lazyload img-product">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-35.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-35.jpg')}}" alt="Image Product"
                                            class="lazyload img-hover">
                                    </a>
                                </div>
                                <div class="card_product-info text-center">
                                    <a href="product-default.html" class="name-product link text-line-clamp-2">
                                        Vine Ring in Platinum with a Tanzanite and Diamonds
                                    </a>
                                    <div class="price-wrap justify-content-center">
                                        <span class="price-new">$2,499.00</span>
                                        <span class="price-old fw-normal text-caption">$2,899.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="group-btn">
                        <a href="compare.html" class="tf-btn btn-fill animate-btn fw-medium">
                            COMPARE <span class="count-item-compare">(4)</span>
                        </a>
                        <button type="button" class="tf-btn fw-medium clear-list-empty">
                            <span>CLEAR ALL</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Compare -->
    <!-- Quick Add -->
    <div class="modal modalCentered fade modal-quick-add" id="quickAdd">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="tf-product-info-wrap mt-0">
                    <div class="tf-product-info-inner tf-product-info-list mb-0">
                        <div class="tf-product-mini-view">
                            <a href="product-default.html" class="prd-image">
                                <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" alt="Image Product">
                            </a>
                            <div class="prd-content">
                                <a href="product-default.html" class="prd-name link h6 fw-normal text-uppercase">
                                    engagement ring in 18k yellow gold
                                </a>
                                <div class="price-wrap">
                                    <span class="price-new price-on-sale h5">$2,499.00</span>
                                    <span class="price-old compare-at-price">$2,899.00</span>
                                </div>
                            </div>
                            <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                        </div>
                        <div class="tf-product-info-variant">
                            <div class="variant-picker-item variant-color">
                                <div class="variant-picker-label h6 fw-normal">
                                    Material:
                                    <span class="variant-picker-label-value value-currentColor">gold</span>
                                </div>
                                <div class="variant-picker-values">
                                    <div class="hover-tooltip color-btn style-image-square active" data-color="gold" data-price="2,499.00">
                                        <span class="check-color">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/material/yellow.jpg')}}" alt="">
                                        </span>
                                        <span class="tooltip">Gold</span>
                                    </div>
                                    <div class="hover-tooltip color-btn style-image-square" data-color="rose" data-price="2,599.00">
                                        <span class="check-color">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/material/pink.jpg')}}" alt="">
                                        </span>
                                        <span class="tooltip">Rose</span>
                                    </div>
                                    <div class="hover-tooltip color-btn style-image-square" data-color="titanium" data-price="2,699.00">
                                        <span class="check-color">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/material/gray.jpg')}}" alt="">
                                        </span>
                                        <span class="tooltip">Titanium</span>
                                    </div>
                                </div>
                            </div>
                            <div class="variant-picker-item variant-size">
                                <div class="variant-picker-label h6 fw-normal">
                                    Size:
                                    <span class="variant-picker-label-value value-currentSize">48</span>
                                </div>
                                <div class="variant-picker-values">
                                    <div class="variant-picker-values">
                                        <div class="btn-group">
                                            <span class="size-btn active" data-size="48" data-price="2,499.00">48</span>
                                            <span class="size-btn" data-size="50" data-price="999.00">50</span>
                                            <span class="size-btn" data-size="52" data-price="1,999.00">52</span>
                                            <span class="size-btn" data-size="54" data-price="2,199.00">54</span>
                                        </div>
                                        <a href="#sizeGuide" data-bs-toggle="offcanvas" class="tf-btn-line style-line-2 fw-normal">
                                            <span class="text-caption">Size Guide</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="variant-picker-item">
                                <div class="variant-picker-label h6 fw-normal">Quantity</div>
                                <div class="variant-picker-values">
                                    <div class="wg-quantity">
                                        <button class="btn-quantity btn-decrease"><i class="icon-minus"></i></button>
                                        <input class="quantity-product" type="text" name="number" value="1">
                                        <button class="btn-quantity btn-increase"><i class="icon-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tf-product-total-quantity mb-0">
                            <div class="group-btn">
                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="tf-btn btn-fill-2 text-uppercase fw-medium animate-btn">

                                    add to bag
                                    <i class="icon-minus d-none d-sm-block"></i>
                                    <span class="price-add d-none d-sm-block">$2,499.00</span>
                                </a>
                                <div class="group-btn-action">
                                    <a href="javascript:void(0);" class="tf-btn-icon hover-tooltip btn-add-wishlist">
                                        <span class="icon icon-heart-2"></span>
                                        <span class="tooltip">Add to Wishlist</span>
                                    </a>
                                    <a href="#compare" data-bs-toggle="modal" aria-controls="compare" class="tf-btn-icon hover-tooltip">
                                        <span class="icon icon-compare"></span>
                                        <span class="tooltip">Compare</span>
                                    </a>
                                </div>
                            </div>
                            <a href="checkout.html" class="tf-btn w-100 text-uppercase fw-medium">
                                buy it now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Quick Add -->
    <!-- Size Guide -->
    <div class="offcanvas offcanvas-end canvas-sidebar canvas-size" id="sizeGuide">
        <div class="canvas-header">
            <h3 class="title fw-normal text-uppercase">size guide</h3>
            <span class="icon-close link icon-close-popup" data-bs-dismiss="offcanvas"></span>
        </div>
        <div class="canvas-body">
            <div class="tf-page-size-chart-content">
                <p class="title h5 fw-normal text-uppercase">know the size</p>
                <ul class="resize-info-list">
                    <li>1. Select an existing ring that fits the desired finger.</li>
                    <li>2. Measure the internal diameter of the ring in mm.</li>
                    <li>3. Select the diameter below to determine your ring size.</li>
                </ul>
                <div class="img-chart">
                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/section/resize-chart.png')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/section/resize-chart.png')}}" alt="" class="lazyload">
                </div>
            </div>
            <div class="tf-table-res-df">
                <p class="title h5 fw-normal text-uppercase">Size chart</p>
                <p class="sub text-main-4 mb-0">
                    At Vemus Jewelry, we want your jewelry to fit flawlessly. Use our size guide to ensure the perfect
                    match
                    for rings, bracelets, and necklaces.
                </p>
            </div>
            <div class="tf-sizeguide-table">
                <table>
                    <thead>
                        <tr>
                            <th>INTERNAL DIAMETER (MM)</th>
                            <th>US</th>
                            <th>US</th>
                            <th>EU</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>13.6</td>
                            <td>E</td>
                            <td>2.75</td>
                            <td>42</td>
                        </tr>
                        <tr>
                            <td>14.0</td>
                            <td>F</td>
                            <td>3.25</td>
                            <td>44</td>
                        </tr>
                        <tr>
                            <td>14.4</td>
                            <td>G</td>
                            <td>3.75</td>
                            <td>45</td>
                        </tr>
                        <tr>
                            <td>14.9</td>
                            <td>H</td>
                            <td>4.25</td>
                            <td>46.5</td>
                        </tr>
                        <tr>
                            <td>15.1</td>
                            <td>I</td>
                            <td>4.5</td>
                            <td>47</td>
                        </tr>
                        <tr>
                            <td>15.5</td>
                            <td>J</td>
                            <td>5</td>
                            <td>48.5</td>
                        </tr>
                        <tr>
                            <td>15.9</td>
                            <td>K</td>
                            <td>5.5</td>
                            <td>50</td>
                        </tr>
                        <tr>
                            <td>16.3</td>
                            <td>l</td>
                            <td>6</td>
                            <td>51</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- /Size Guide -->
    <!-- Search -->
    <div class="offcanvas offcanvas-top offcanvas-search" id="search">
        <div class="offcanvas-content">
            <div class="container">
                <div class="popup-content">
                    <form class="form-search">
                        <fieldset>
                            <input type="text" placeholder="ENTER YOUR SEARCH" class="" name="text" tabindex="0" value="" aria-required="true"
                                required="">
                        </fieldset>
                        <button type="submit" class="link"><i class="icon icon-search"></i></button>
                        <span class="icon-close-popup" data-bs-dismiss="offcanvas">
                            <i class="icon-close"></i>
                        </span>
                    </form>
                    <div class="tf-grid-layout sm-col-2">
                        <div class="feature-wrap">
                            <p class="title">QUICK LINK</p>
                            <ul class="quick-link-list">
                                <li><a href="shop-collection-list.html" class="link-item text-main-4 link">Best Sellers</a></li>
                                <li><a href="shop-collection-list.html" class="link-item text-main-4 link">Bracelets</a></li>
                                <li><a href="shop-collection-list.html" class="link-item text-main-4 link">Earrings</a></li>
                                <li><a href="shop-collection-list.html" class="link-item text-main-4 link">Rings</a></li>
                            </ul>
                        </div>
                        <div class="feature-wrap">
                            <p class="title">SUGGESTION FOR YOU</p>
                            <ul class="product-list">
                                <li>
                                    <div class="tf-product-mini-view">
                                        <a href="product-default.html" class="prd-image">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-28.jpg')}}" alt="">
                                        </a>
                                        <div class="prd-content">
                                            <a href="product-default.html" class="prd-name link text-uppercase">
                                                engagement ring in 18k yellow gold
                                            </a>
                                            <div class="price-wrap">
                                                <span class="price-new price-on-sale">$2,499.00</span>
                                                <span class="price-old compare-at-price text-caption">$2,623.95</span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="tf-product-mini-view">
                                        <a href="product-default.html" class="prd-image">
                                            <img src="{{URL::asset('frontend/vemus-package/vemus/images/products/product-32.jpg')}}" alt="">
                                        </a>
                                        <div class="prd-content">
                                            <a href="product-default.html" class="prd-name link text-uppercase">
                                                Infinite Lab - Grown Diamond Bangle
                                            </a>
                                            <div class="price-wrap">
                                                <span class="price-new price-on-sale">$2,499.00</span>
                                                <span class="price-old compare-at-price text-caption">$2,623.95</span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span class="close" data-bs-dismiss="offcanvas"></span>
    </div>
    <!-- /Search -->

    <!-- Toolbar -->
    <div class="tf-toolbar-bottom">
        <div class="toolbar-item">
            <a href="shop-default.html">
                <span class="toolbar-icon">
                    <i class="icon icon-menu-home"></i>
                </span>
                <span class="toolbar-label">Shop</span>
            </a>
        </div>
        <div class="toolbar-item">
            <a href="#search" data-bs-toggle="offcanvas">
                <span class="toolbar-icon">
                    <i class="icon icon-search-2"></i>
                </span>
                <span class="toolbar-label">Search</span>
            </a>
        </div>
        <div class="toolbar-item">
            <a href="account-page.html">
                <span class="toolbar-icon">
                    <i class="icon icon-user-2"></i>
                </span>
                <span class="toolbar-label">Account</span>
            </a>
        </div>
        <div class="toolbar-item">
            <a href="wishlist.html">
                <span class="toolbar-icon">
                    <i class="icon icon-hearth-3"></i>
                    <span class="toolbar-count">0</span>
                </span>
                <span class="toolbar-label">Wishlist</span>
            </a>
        </div>
        <div class="toolbar-item">
            <a href="shop-cart.html">
                <span class="toolbar-icon">
                    <i class="icon icon-cart-2"></i>
                    <span class="toolbar-count">0</span>
                </span>
                <span class="toolbar-label">Cart</span>
            </a>
        </div>
    </div>
    <!-- /Toolbar -->
    <!-- Unavailable -->
    <div class=" modal modalCentered fade modal-unavailable" id="unavailable">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close-popup" data-bs-dismiss="modal">
                    <i class="icon-close"></i>
                </span>
                <div class="tf-product-notify">
                    <h4 class="title">Notify me when it back in stock</h4>
                    <p class="sub-title text-main-6">Enter your email address to be notified if the product becomes available
                        again.</p>
                    <form class="style-border form-notify">
                        <div class="form-content-2">
                            <input type="text" required="" placeholder="Name">
                            <input type="text" required="" placeholder="Email*">
                        </div>
                        <button type="submit" class="tf-btn btn-fill-2 w-100 fw-medium animate-btn">
                            submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Unavailable -->
    <!-- Javascript -->
    @include('frontend.layouts.js')
</body>

</html>
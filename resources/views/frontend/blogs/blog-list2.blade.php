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
        <!-- Page Title -->
        <section class="flat-spacing-2 pb-0">
            <div class="container">
                <div class="page-title">
                    <div class="breadcrumbs">
                        <ul class="bread-wrap">
                            <li><a href="index.html" class="text-main-4 link-secondary">Home</a></li>
                            <li class="br-line w-12 bg-main"></li>
                            <li>
                                <p>Collections</p>
                            </li>
                        </ul>
                        <h1 class="heading fw-normal text-uppercase">
                            stories
                            <span class="number-count">
                                12
                            </span>
                        </h1>
                    </div>
                    <div class="box-text">
                        <p class="text-main-4">
                            Discover the stories behind our exquisite pieces—timeless craftsmanship, meaningful designs,
                            <br class="d-none d-xxl-block">
                            and the moments that make them unforgettable.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Page Title -->
        <section class="flat-spacing">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tf-grid-layout sm-col-2 lg-col-3">
                            <div class="article-blog style-row hover-img wd-full">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-3.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-3.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h3>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                Behind the Sparkle: Our Iconic Creations
                                            </a>
                                        </h3>
                                        <p class="text-main-6">
                                            Every piece of jewelry has a story to tell. Dive into the inspiration, craftsmanship, and details behind
                                            some of our most iconic and best-loved designs. Discover what makes them special and why they remain
                                            favorites among our customers...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="article-blog hover-img">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-4.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-4.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h4>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                Gold vs. Silver: Which One Suits You Best?
                                            </a>
                                        </h4>
                                        <p class="  text-main-6 text-line-clamp-2">
                                            Choosing between gold and silver jewelry can be tricky. In this guide, we break down the key differences,
                                            including how each metal...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="article-blog hover-img">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-6.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-6.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h4>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                How to Care for Your Jewelry
                                            </a>
                                        </h4>
                                        <p class="  text-main-6 text-line-clamp-2">
                                            Choosing between gold and silver jewelry can be tricky. In this guide, we break down the key differences,
                                            including how each metal...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="article-blog hover-img">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-2.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-2.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h4>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                The Art of Timeless Jewelry
                                            </a>
                                        </h4>
                                        <p class="  text-main-6 text-line-clamp-2">
                                            Jewelry is more than just an accessory—it’s a reflection of craftsmanship, passion, and heritage. In this
                                            blog, we explore the meticulous...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="article-blog hover-img">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-7.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-7.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h4>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                Layering Like a Pro: Tips for Stacking Jewelry
                                            </a>
                                        </h4>
                                        <p class="  text-main-6 text-line-clamp-2">
                                            Choosing between gold and silver jewelry can be tricky. In this guide, we break down the key differences,
                                            including how each metal...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="article-blog hover-img">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-5.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-5.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h4>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                The Symbolism Behind Your Favorite Gemstones
                                            </a>
                                        </h4>
                                        <p class="  text-main-6 text-line-clamp-2">
                                            Gemstones are not just beautiful—they carry deep meanings and histories. Explore the symbolism of popular
                                            gemstones, their cultural...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="article-blog hover-img">
                                <div class="entry_image">
                                    <a href="blog-single.html" class="image img-style">
                                        <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-1.jpg')}}" alt="Blog" class="lazyload">
                                    </a>
                                    <div class="entry_tag">
                                        <a href="blog-single.html" class="name-tag text-caption link">JewelryTrends</a>
                                        <a href="blog-single.html" class="name-tag text-caption link">Craftsmanship</a>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="box-title">
                                        <ul class="meta-list">
                                            <li class="entry_author">
                                                <div class="avt">
                                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/avatar/avt-1.jpg')}}" alt="" class="lazyload">
                                                </div>
                                                <a href="blog-single.html" class="name_author   text-main-4 link">Vincent</a>
                                            </li>
                                            <li class="br-line"></li>
                                            <li class="entry_day">
                                                <p class="letter-space-0 text-main-4">19 September 2024</p>
                                            </li>
                                        </ul>
                                        <h4>
                                            <a href="blog-single.html" class="link fw-medium text-black text-uppercase">
                                                Jewelry Styling Tips for Every Occasion
                                            </a>
                                        </h4>
                                        <p class="  text-main-6 text-line-clamp-2">
                                            Whether you're dressing up for a special event or looking for everyday elegance, the right jewelry can
                                            elevate any outfit. Learn expert styling...
                                        </p>
                                    </div>
                                    <div class="box-btn">
                                        <a href="blog-single.html" class="tf-btn-line text-uppercase lh-28 fw-normal">
                                            READ MORE
                                            <i class="icon-arrow-top-right fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="wd-full">
                                <div class="wg-pagination">
                                    <a href="#" class="tf-btn-line style-line-2">
                                        <span class="text-body">PREV</span>
                                    </a>
                                    <ul class="pagition-list">
                                        <li>
                                            <p class="pagination-item active">1</p>
                                        </li>
                                        <li><a href="#" class="pagination-item link">2</a></li>
                                        <li><a href="#" class="pagination-item link">3</a></li>
                                    </ul>
                                    <a href="#" class="tf-btn-line style-line-2">
                                        <span class="text-body">NEXT</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer -->
      @include('frontend.layouts.footer')
        <!-- /Footer -->
    </div>
    <!-- Button Sidebar Blog -->
    <div class="btn-sidebar-mb right">
        <button data-bs-toggle="offcanvas" data-bs-target="#mbSidebar">
            <i class="icon icon-sidebar"></i>
        </button>
    </div>
    <!-- /Button Sidebar Blog -->
    <!-- Sidebar Blog-->
    <div class="offcanvas offcanvas-end canvas-sidebar" id="mbSidebar">
        <div class="canvas-wrapper">
            <div class="canvas-header">
                <span class="title">SIDEBAR</span>
                <span class="icon-close link icon-close-popup" data-bs-dismiss="offcanvas"></span>
            </div>
            <div class="canvas-body blog-sidebar">
                <div class="sidebar-item">
                    <h5 class="sb-title text-uppercase fw-normal">Categories</h5>
                    <ul class="sb-category">
                        <li><a href="#" class="text-main-4 link">Craftsmanship & Design</a></li>
                        <li><a href="#" class="text-main-4 link">Inspiration & Trends</a></li>
                        <li><a href="#" class="text-main-4 link">Customer Stories</a></li>
                        <li><a href="#" class="text-main-4 link">Behind the Brand</a></li>
                        <li><a href="#" class="text-main-4 link">Care & Maintenance</a></li>
                    </ul>
                </div>
                <div class="sidebar-item">
                    <h5 class="sb-title text-uppercase fw-normal">recent posts</h5>
                    <ul class="sb-recent">
                        <li>
                            <div class="wg-recent hover-img">
                                <a href="#" class="image img-style">
                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-1.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-1.jpg')}}" alt="" class="layzload">
                                </a>
                                <div class="content">
                                    <ul class="entry_meta">
                                        <li> 20 Sep, 2024</li>
                                        <li>/</li>
                                        <li>3 Comments</li>
                                    </ul>
                                    <a href="#" class="fw-medium text-uppercase link text-line-clamp-2">
                                        Timeless Jewelry: The Craft Behind Elegance
                                    </a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="wg-recent hover-img">
                                <a href="#" class="image img-style">
                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-2.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-2.jpg')}}" alt="" class="layzload">
                                </a>
                                <div class="content">
                                    <ul class="entry_meta">
                                        <li> 20 Sep, 2024</li>
                                        <li>/</li>
                                        <li>3 Comments</li>
                                    </ul>
                                    <a href="#" class="fw-medium text-uppercase link text-line-clamp-2">
                                        Jewelry Styling: Perfect Looks for Any Occasion
                                    </a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="wg-recent hover-img">
                                <a href="#" class="image img-style">
                                    <img src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-3.jpg')}}" data-src="{{URL::asset('frontend/vemus-package/vemus/images/blog/blog-3.jpg')}}" alt="" class="layzload">
                                </a>
                                <div class="content">
                                    <ul class="entry_meta">
                                        <li> 20 Sep, 2024</li>
                                        <li>/</li>
                                        <li>3 Comments</li>
                                    </ul>
                                    <a href="#" class="fw-medium text-uppercase link text-line-clamp-2">
                                        Behind the Sparkle: Our Iconic Creations
                                    </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="sidebar-item">
                    <h5 class="sb-title text-uppercase fw-normal">tags</h5>
                    <ul class="sb-tag">
                        <li><a href="#" class="text-body text-main-4 link">JewelryTrends</a></li>
                        <li><span class="text-body text-main-4">/</span></li>
                        <li><a href="#" class="text-body text-main-4 link">TimelessElegance</a></li>
                        <li><span class="text-body text-main-4">/</span></li>
                        <li><a href="#" class="text-body text-main-4 link">Craftsmanship</a></li>
                        <li><span class="text-body text-main-4">/</span></li>
                        <li><a href="#" class="text-body text-main-4 link">JewelryCare</a></li>
                        <li><span class="text-body text-main-4">/</span></li>
                        <li><a href="#" class="text-body text-main-4 link">LuxuryDesign</a></li>
                        <li><span class="text-body text-main-4">/</span></li>
                        <li><a href="#" class="text-body text-main-4 link">BehindTheSparkle</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /Sidebar Blog -->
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
    <!-- Javascript -->
    @include('frontend.layouts.js')
</body>

</html>
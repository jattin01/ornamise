<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
   public function index()
    {
        return view('frontend.index');
    }

       public function shopDefault()
    {
        return view('frontend.shop.default');
    }

       public function productDefault()
    {
        return view('frontend.products.default');
    }

    
    public function about()
    {
        return view('frontend.pages.about');
    }


    public function contact()
    {
        return view('frontend.pages.contact');
    }


    public function faq()
    {
        return view('frontend.pages.faq');
    }


    public function myAccount()
    {
        return view('frontend.pages.my-account');
    }

  
    public function cartDrawer()
    {
        return view('frontend.pages.cart-drawer');
    }


    public function beforeYouLeave()
    {
        return view('frontend.pages.before-you-leave');
    }

    
    public function productPopup()
    {
        return view('frontend.pages.product-popup');
    }

   
    public function stores()
    {
        return view('frontend.pages.stores');
    }

    
    public function newspaperPopup()
    {
        return view('frontend.pages.newspaper-popup');
    }

    public function comingSoon()
    {
        return view('frontend.pages.coming-soon');
    }
    public function singlePost()
    {
        return view('frontend.blogs.single-post');
    }
    public function blogList()
    {
        return view('frontend.blogs.blog-list-style');
    }
    public function blogList2()
    {
        return view('frontend.blogs.blog-list-style2'); 
    }
}

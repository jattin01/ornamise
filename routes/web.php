<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendController;

Route::get('/', [FrontendController::class, 'index'])->name('home');
//Routes for shop pages
Route::get('/shop/default',[FrontendController::class,'shopDefault'])->name('shop-default');
Route::get('/products/default',[FrontendController::class,'productDefault'])->name('product-default');
Route::get('/home', [FrontendController::class, 'index'])->name('home');
Route::get('/about',[FrontendController::class,'about'])->name('about');
Route::get('/contact',[FrontendController::class,'contact'])->name('contact');
Route::get('/faq',[FrontendController::class,'faq'])->name('faq');
Route::get('/my-account',[FrontendController::class,'myAccount'])->name('my-account');
Route::get('/cart-drawer',[FrontendController::class,'cartDrawer'])->name('cart-drawer');
Route::get('/beforeyou-leave',[FrontendController::class,'beforeYouLeave'])->name('before-you-leave');
Route::get('/product-popup',[FrontendController::class,'productPopup'])->name('product-popup');
Route::get('/stores',[FrontendController::class,'stores'])->name('stores');
Route::get('/newspaper-popup',[FrontendController::class,'newspaperPopup'])->name('newspaper-popup');
Route::get('/coming-soon',[FrontendController::class,'comingSoon'])->name('coming-soon');

Route::get('/single-post',[FrontendController::class,'singlePost'])->name('single-post');
Route::get('/blog-list-style',[FrontendController::class,'blogList'])->name('blog-list-style');
Route::get('/blog-list-style2',[FrontendController::class,'blogList2'])->name('blog-list-style2 ');
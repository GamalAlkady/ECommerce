@extends('frontend.layouts.master')
@section('title',settings('app_name').' || HOME PAGE')
@section('main-content')
<!-- Slider Area -->
@if(count($banners)>0)
    <section id="Gslider" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            @foreach($banners as $key=>$banner)
        <li data-target="#Gslider" data-slide-to="{{$key}}" class="{{(($key==0)? 'active' : '')}}"></li>
            @endforeach

        </ol>
        <div class="carousel-inner" role="listbox">
                @foreach($banners as $key=>$banner)
                <div class="carousel-item {{(($key==0)? 'active' : '')}}">
                    <img class="first-slide" src="{{$banner->photo}}" alt="First slide">
                    <div class="carousel-caption d-none d-md-block text-left">
                        <h1 class="wow fadeInDown">{{$banner->title}}</h1>
                        <p>{!! html_entity_decode($banner->description) !!}</p>
                        <a class="btn btn-lg ws-btn wow fadeInUpBig" href="{{route('product.index')}}" role="button">{{__('Shop Now')}}
                            <i class="far fa-arrow-alt-circle-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
        <a class="carousel-control-prev" href="#Gslider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">{{__('Previous')}}</span>
        </a>
        <a class="carousel-control-next" href="#Gslider" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">{{__('Next')}}</span>
        </a>
    </section>
@endif

<!--/ End Slider Area -->

<!-- Start Small Banner  -->
<section class="small-banner section">
    <div class="container-fluid">
        <div class="row">
            @if($categories)
                @php $bannerCategories=$categories->take(3); @endphp
                @foreach($bannerCategories as $cat)
                     <div class="col-lg-4 col-md-6 col-12">
                         <div class="single-banner rounded" >
                             @if($cat->photo)
                                 <img src="{{$cat->photo}}" alt="{{$cat->photo}}" style="height: 244px;">
                             @else
                                 <img src="https://via.placeholder.com/600x370" alt="#">
                             @endif
                             <div class="content" style="background-color: #eee">
                                 <h3>{{$cat->title}}</h3>
                                 <a href="{{route('products',['category'=>$cat->slug])}}">{{__('Discover Now')}}</a>
                             </div>
                         </div>
                     </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
<!-- End Small Banner -->

<script> products={{\Illuminate\Support\Js::from($products)}}</script>
<!-- Start Trending Products -->
@php $trendingProducts = $products->where('is_trend',1); @endphp
@if(count($trendingProducts))
<div class="product-are section mt-3">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h2>{{__('Trending Products')}}</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-info">
                        <div class="nav-main">
                            <!-- Tab Nav -->
                            <ul class="nav nav-tabs filter-tope-group" id="myTab" role="tablist">
                                @if($categories)
                                <button class="btn" style="background:black"data-filter="*">
                                    {{__('All Products')}}
                                </button>
                                    @foreach($categories as $key=>$cat)

                                    <button class="btn" style="background:none;color:black;"data-filter=".{{$cat->id}}">
                                        {{$cat->title}}
                                    </button>
                                    @endforeach
                                @endif
                            </ul>
                            <!--/ End Tab Nav -->
                        </div>
                        <div class="tab-content isotope-grid" id="myTabContent">
                             <!-- Start Single Tab -->
                                @foreach($trendingProducts as $key=>$product)
                                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item {{$product->cat_id}}">
                                    <div class="single-product">
                                        {{--  Start Data Modal--}}
                                        <span class="rate" data-rate="{{$product->rate}}"></span>
                                        <span class="rate-count" data-rate_count="{{$product->rateCount}}"></span>
                                        {{--  End Data Modal--}}

                                        <div class="product-img">
                                            <a class="photos" href="{{route('products.details',$product->slug)}}" data-photos="{{$product->photo}}">
                                                @php
                                                    $photo=explode(',',$product->photo);
                                                @endphp
                                                <img class="default-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                                <img class="hover-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                                @if($product->stock<=0)
                                                    <span class="out-of-stock">{{__('Sale out')}}</span>
                                                @elseif($product->condition=='new')
                                                    <span class="new">{{__('New')}}</span
                                                @elseif($product->condition=='hot')
                                                    <span class="hot">{{__('Hot')}}</span>
                                                @else
                                                    <span class="price-dec">{{$product->discount}}% Off</span>
                                                @endif
                                            </a>
                                            <div class="button-head">
                                                <div class="product-action">
                                                    <a data-toggle="modal" data-target="#productModal" data-id="{{$product->id}}" title="Quick View" href="#"><i class=" ti-eye"></i><span>{{__('Quick Shop')}}</span></a>
                                                    <a title="Wishlist" href="{{route('add-to-wishlist',$product->slug)}}" ><i class=" ti-heart "></i><span>{{__('Add to Wishlist')}}</span></a>
                                                </div>
                                                <div class="product-action-2">
                                                    <a title="Add to cart" href="{{route('add-to-cart',$product->slug)}}">{{__('Add to cart')}}</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-content">
                                            <h3><a class="product-title" href="{{route('products.details',$product->slug)}}">{{$product->title}}</a></h3>
                                            <div class="product-price">
                                                @php
                                                    $after_discount=($product->price-($product->price*$product->discount)/100);
                                                @endphp
                                                <span>${{number_format($after_discount,2)}}</span>
                                                <del style="padding-left:4%;">${{number_format($product->price,2)}}</del>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                             <!--/ End Single Tab -->
                        <!--/ End Single Tab -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endif
<!-- End Trending Products -->

<!-- Start Featured Products  -->
@php $featuredProducts = $products->where('is_featured',1); @endphp
@if(count($featuredProducts))
<section class="midium-banner mt-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <h2>{{__('Featured Products')}}</h2>
                </div>
            </div>
        </div>

        <div class="row">
        @foreach($featuredProducts as $data)
            <!-- Single Banner  -->
                <div class="col-lg-4 col-md-4 col-12 mb-2">
                    <div class="single-banner">
                        @php
                            $photo=explode(',',$data->photo);
                        @endphp
                        <img src="{{$photo[0]}}" alt="{{$photo[0]}}" style="width: 300px;height: 350px" >
                        <div class="content">
                            <p>{{$data->cat_info['title']}}</p>
                            <h3>{{$data->title}}
                                @if(!empty($data->discount))
                                <br>{{__('Up to')}}<span> {{$data->discount}} {{$data->currency?->code}}</span>
                                @endif
                            </h3>
                            <a href="{{route('products.details',$data->slug)}}">{{__('Shop Now')}}</a>
                        </div>
                    </div>
                </div>
                <!-- /End Single Banner  -->
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- End Featured Products -->

<!-- Start Most Popular -->
@php $hotProducts = $products->where('condition','hot');@endphp
@if(count($hotProducts))
<div class="product-area most-popular section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <h2>{{__('Hot Products')}}</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="owl-carousel popular-slider">
                    @foreach($hotProducts as $product)
                            <!-- Start Single Product -->
                        <div class="single-product">
                            <div class="product-img">
                                <a class="photos" href="{{route('products.details',$product->slug)}}" data-photos="{{$product->photo}}">
                                    @php
                                        $photo=explode(',',$product->photo);
                                    // dd($photo);
                                    @endphp
                                    <img class="default-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                    <img class="hover-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                    {{-- <span class="out-of-stock">Hot</span> --}}
                                </a>
                                <div class="button-head">
                                    <div class="product-action">
                                        <a data-toggle="modal" data-target="#productModal" data-id="{{$product->id}}" title="Quick View" href="#"><i class=" ti-eye"></i><span>{{__('Quick Shop')}}</span></a>
                                        <a title="Wishlist" href="{{route('add-to-wishlist',$product->slug)}}" ><i class=" ti-heart "></i><span>{{__('Add to Wishlist')}}</span></a>
                                    </div>
                                    <div class="product-action-2">
                                        <a href="{{route('add-to-cart',$product->slug)}}">{{__('Add to cart')}}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3><a class="title" href="{{route('products.details',$product->slug)}}">{{$product->title}}</a></h3>
                                <div class="product-price">
                                    <span class="old">${{number_format($product->price,2)}}</span>
                                    @php
                                    $after_discount=($product->price-($product->price*$product->discount)/100)
                                    @endphp
                                    <span>${{number_format($after_discount,2)}}</span>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Product -->
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<!-- End Most Popular Area -->

<!-- Start Latest Products  -->
@php
    $ids = array_merge($featuredProducts->pluck('id')->toArray(),$trendingProducts->pluck('id')->toArray());
    $latestProducts=$products->except($ids)->take(6);
@endphp
<section class="shop-home-list section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="row">
                    <div class="col-12">
                        <div class="shop-section-title section-title">
                            <h2>{{__('Latest Products')}}</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach($latestProducts as $product)
                        <div class="col-md-4">
                            <!-- Start Single List  -->
                            <div class="single-list">
                                <div class="row">
                                <div class="col-lg-6 col-md-6 col-12">
                                    <div class="list-image overlay">
                                        @php
                                            $photo=explode(',',$product->photo);
                                        @endphp
                                        <img src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                        <a href="{{route('add-to-cart',$product->slug)}}" class="buy"><i class="fa fa-shopping-bag"></i></a>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-12 no-padding">
                                    <div class="content">
                                        <h4 class="title"><a href="#">{{$product->title}}</a></h4>
                                        <p class="price with-discount">${{number_format($product->price)}}</p>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <!-- End Single List  -->
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Shop Home List  -->

<!-- Start Shop Blog  -->
<section class="shop-blog section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title mb-5">
                    <h2>{{__('From Our Blog')}}</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @if($posts)
                @foreach($posts as $post)
                    <div class="col-lg-4 col-md-6 col-12">
                        <!-- Start Single Blog  -->
                        <div class="shop-single-blog">
                            <img src="{{$post->photo}}" alt="{{$post->photo}}">
                            <div class="content">
                                <p class="date">{{$post->created_at->format('d M , Y. D')}}</p>
                                <a href="{{route('blog.detail',$post->slug)}}" class="title">{{$post->title}}</a>
                                <a href="{{route('blog.detail',$post->slug)}}" class="more-btn">{{__('Continue Reading')}}</a>
                            </div>
                        </div>
                        <!-- End Single Blog  -->
                    </div>
                @endforeach
            @endif

        </div>
    </div>
</section>
<!-- End Shop Blog  -->

<!-- Start Shop Services Area -->
@include('frontend.includes.shop-services')
<!-- End Shop Services Area -->

@include('frontend.includes.newsletter')

<!-- Modal -->
<x-modal-product />
@endsection

@push('styles')
{{--    <link href="{{asset('frontend/owl-carousel/owl.carousel.css')}}" rel="stylesheet">--}}
{{--    <link href="{{asset('frontend/owl-carousel/owl.theme.default.css')}}" rel="stylesheet">--}}
    <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5f2e5abf393162001291e431&product=inline-share-buttons' async='async'></script>
    <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5f2e5abf393162001291e431&product=inline-share-buttons' async='async'></script>

    <style>
        /* Banner Sliding */
        #Gslider .carousel-inner {
        background: #000000;
        color:black;
        }

        #Gslider .carousel-inner{
        height: 550px;
        }
        #Gslider .carousel-inner img{
            width: 100% !important;
            opacity: .8;
        }

        #Gslider .carousel-inner .carousel-caption {
        bottom: 60%;
        }

        #Gslider .carousel-inner .carousel-caption h1 {
        font-size: 50px;
        font-weight: bold;
        line-height: 100%;
        color: #F7941D;
        }

        #Gslider .carousel-inner .carousel-caption p {
        font-size: 18px;
        color: black;
        margin: 28px 0 28px 0;
        }

        #Gslider .carousel-indicators {
        bottom: 70px;
        }

        .isotope .isotope-item
        {
            -webkit-transition-property: right, top, -webkit-transform, opacity;
            -moz-transition-property: right, top, -moz-transform, opacity;
            -ms-transition-property: right, top, -ms-transform, opacity;
            -o-transition-property: right, top, -o-transform, opacity;
            transition-property: right, top, transform, opacity;
        }


    </style>
@endpush

@push('scripts')
{{--    <script src="{{asset('frontend/owl-carousel/owl.carousel.js')}}"></script>--}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>

        /*==================================================================
        [ Isotope ]*/
        var $topeContainer = $('.isotope-grid');
        var $filter = $('.filter-tope-group');

        // filter items on button click
        $filter.each(function () {
            $filter.on('click', 'button', function () {
                var filterValue = $(this).attr('data-filter');
                $topeContainer.isotope({filter: filterValue});
            });

        });

        // init Isotope
        $(window).on('load', function () {
            var $grid = $topeContainer.each(function () {
                $(this).isotope({
                    originLeft:(document.body.dir==='ltr'),
                    itemSelector: '.isotope-item',
                    layoutMode: 'fitRows',
                    percentPosition: true,
                    animationEngine : 'best-available',
                    masonry: {
                        columnWidth: '.isotope-item'
                    }
                });
            });
        });

        var isotopeButton = $('.filter-tope-group button');

        $(isotopeButton).each(function(){
            $(this).on('click', function(){
                for(var i=0; i<isotopeButton.length; i++) {
                    $(isotopeButton[i]).removeClass('how-active1');
                }

                $(this).addClass('how-active1');
            });
        });
    </script>
    <script>
         function cancelFullScreen(el) {
            var requestMethod = el.cancelFullScreen||el.webkitCancelFullScreen||el.mozCancelFullScreen||el.exitFullscreen;
            if (requestMethod) { // cancel full screen.
                requestMethod.call(el);
            } else if (typeof window.ActiveXObject !== "undefined") { // Older IE.
                var wscript = new ActiveXObject("WScript.Shell");
                if (wscript !== null) {
                    wscript.SendKeys("{F11}");
                }
            }
        }

        function requestFullScreen(el) {
            // Supports most browsers and their versions.
            var requestMethod = el.requestFullScreen || el.webkitRequestFullScreen || el.mozRequestFullScreen || el.msRequestFullscreen;

            if (requestMethod) { // Native full screen.
                requestMethod.call(el);
            } else if (typeof window.ActiveXObject !== "undefined") { // Older IE.
                var wscript = new ActiveXObject("WScript.Shell");
                if (wscript !== null) {
                    wscript.SendKeys("{F11}");
                }
            }
            return false
        }
    </script>

@endpush

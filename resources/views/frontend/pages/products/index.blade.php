@extends('frontend.layouts.master')

@section('title','E-SHOP || PRODUCT PAGE')

@section('main-content')
{{--    {{$products['current_page']}}--}}
    <script> products={{\Illuminate\Support\Js::from($products)}}</script>

    <!-- Breadcrumbs -->
    <x-breadcrumbs title="Products List" />
    <!-- End Breadcrumbs -->
{{--    <form action="{{route('product-grids')}}" method="GET">--}}
    <form action="{{route('products.filter')}}" method="POST">
    @csrf
        <input type="hidden" name="category" value="{{request()->query('category')}}">
        <input type="hidden" name="brand" value="{{request()->query('brand')}}">
    <!-- Product Style 1 -->
        <section class="product-area shop-sidebar shop-list shop section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-12">
                        <div class="shop-sidebar">
                            <!-- Single Widget -->
                            <x-widget  name="category" nameChild="subCategory" title="Categories" :menu="Helper::getCategoriesWithChilds()"
                                       route="{{currentRoute()}}" child="child_cat" childRoute="{{currentRoute()}}" />

                            <!-- Shop By Price -->
                            <div class="single-widget range">
                                <h3 class="title">{{__('Products by Price')}}</h3>
                                <div class="price-filter">
                                    <div class="price-filter-inner">
                                        <div id="slider-range" data-min="0" data-max="{{$products->max('price')}}"></div>
                                        <div class="product_filter">
                                            <button type="submit" class="filter_button">{{__('Filter')}}</button>
                                            <div class="label-input">
                                                <span>{{__('Range')}}:</span>
                                                <input style="" type="text" id="amount" readonly/>
                                                <input type="hidden" name="price_range" id="price_range" value="{{request()->query('price')}}"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <ul class="check-box-list">
                                    <li>
                                        <label class="checkbox-inline" for="1"><input name="news" id="1" type="checkbox">$20 - $50<span class="count">(3)</span></label>
                                    </li>
                                    <li>
                                        <label class="checkbox-inline" for="2"><input name="news" id="2" type="checkbox">$50 - $100<span class="count">(5)</span></label>
                                    </li>
                                    <li>
                                        <label class="checkbox-inline" for="3"><input name="news" id="3" type="checkbox">$100 - $250<span class="count">(8)</span></label>
                                    </li>
                                </ul> --}}
                            </div>
                            <!--/ End Shop By Price -->
                            <!-- Single Widget -->
                            <div class="single-widget recent-post">
                                <h3 class="title">{{__('Recent posts')}}</h3>
                            {{-- {{dd($recent_products)}} --}}
                            @foreach($recent_products as $product)
                                <!-- Single Post -->
                                    @php
                                        $photo=explode(',',$product->photo);
                                    @endphp
                                    <div class="single-post first">
                                        <div class="image">
                                            <img src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                        </div>
                                        <div class="content">
                                            <h5><a href="{{route('products.details',$product->slug)}}">{{$product->title}}</a></h5>
                                            @php
                                                $org=($product->price-($product->price*$product->discount)/100);
                                            @endphp
                                            <p class="price"><del class="text-muted">${{number_format($product->price,2)}}</del>   ${{number_format($org,2)}}  </p>
                                        </div>
                                    </div>
                                    <!-- End Single Post -->
                                @endforeach
                            </div>
                            <!--/ End Single Widget -->
                            <!-- Single Widget -->
{{--                            <x-widget  name="brand" title="Brands" :menu="$brands" route="{{currentRoute()}}"  />--}}
                            <!--/ End Single Widget -->
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8 col-12">
                        <div class="row">
                            <div class="col-12">
                                <!-- Shop Top -->
                                <div class="shop-top">
                                    <div class="shop-shorter">
                                        <div class="single-shorter">
                                            <label>{{__('Show')}} :</label>
                                            <select class="show" name="show" onchange="this.form.submit();">
                                                <option value="">{{__('Default')}}</option>
                                                <option value="9"  @selected(request()->show =='9') >09</option>
                                                <option value="15" @selected(request()->show =='15')>15</option>
                                                <option value="21" @selected(request()->show =='21')>21</option>
                                                <option value="30" @selected(request()->show =='30')>30</option>
                                            </select>
                                        </div>
                                        <div class="single-shorter">
                                            <label>{{__('Sort By')}} :</label>
                                            <select class='sortBy' name='sortBy' onchange="this.form.submit();">
                                                <option value="">{{__('Default')}}</option>
                                                <option value="title" @selected(request()->sortBy =='title')>{{__('Title')}}</option>
                                                <option value="price" @selected(request()->sortBy =='price')>{{__('Price')}}</option>
{{--                                                <option value="category" @if(!empty($_GET['sortBy']) && $_GET['sortBy']=='category') selected @endif>{{__('Category')}}</option>--}}
{{--                                                <option value="brand" @if(!empty($_GET['sortBy']) && $_GET['sortBy']=='brand') selected @endif>{{__('Brand')}}</option>--}}
                                            </select>
                                        </div>
                                    </div>
                                    <ul class="view-mode">
                                        <li @class(['active'=>(!request()->routeIs('products.list'))]) ><a href="{{(request()->routeIs('products.list'))?route('products'):'javascript:void(0)'}}"><i class="fa fa-th-large"></i></a></li>
                                        <li @class(['active'=>(request()->routeIs('products.list'))]) ><a href="{{(!request()->routeIs('products.list'))?route('products.list'):'javascript:void(0)'}}"><i class="fa fa-th-list"></i></a></li>
{{--                                        <li @class(['active'=>(!request()->routeIs('products.list'))]) ><a href="{{(request()->routeIs('products.list'))?route('products'):'javascript:void(0)'}}"><i class="fa fa-th-large"></i></a></li>--}}
{{--                                        <li @class(['active'=>(request()->routeIs('products.list'))]) ><a href="{{(!request()->routeIs('products.list'))?route('products.list'):'javascript:void(0)'}}"><i class="fa fa-th-list"></i></a></li>--}}
                                    </ul>
                                </div>
                                <!--/ End Shop Top -->
                            </div>
                        </div>

                    @section('products')
                            <div class="row">
                                {{-- {{$products}} --}}
                                @if(count($products)>0)
                                    @foreach($products as $product)
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="single-product">
                                                <div class="product-img">
                                                    <a href="{{route('products.details',$product->slug)}}">
                                                        @php
                                                            $photo=explode(',',$product->photo);
                                                        @endphp
                                                        <img class="default-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                                        <img class="hover-img" src="{{$photo[0]}}" alt="{{$photo[0]}}">
                                                        @if($product->discount)
                                                            <span class="price-dec">{{$product->discount}} % Off</span>
                                                        @endif
                                                    </a>
                                                    <div class="button-head">
                                                        <div class="product-action">
                                                            <a data-toggle="modal" data-target="#productModal" data-id="{{$product->id}}" title="Quick View" href="#"><i class=" ti-eye"></i><span>{{__('Quick Shop')}}</span></a>
                                                            <a title="Wishlist" href="{{route('add-to-wishlist',$product->slug)}}" class="wishlist" data-id="{{$product->id}}"><i class=" ti-heart "></i><span>{{__('Add to Wishlist')}}</span></a>
                                                        </div>
                                                        <div class="product-action-2">
                                                            <a title="Add to cart" href="{{route('add-to-cart',$product->slug)}}">{{__('Add to cart')}}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="product-content">
                                                    <h3><a href="{{route('products.details',$product->slug)}}">{{$product->title}}</a></h3>
                                                    @php
                                                        $after_discount=($product->price-($product->price*$product->discount)/100);
                                                    @endphp
                                                    <span>${{number_format($after_discount,2)}}</span>
                                                    <del style="padding-left:4%;">${{number_format($product->price,2)}}</del>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <h4 class="text-warning" style="margin:100px auto;">{{__('There are no products.')}}</h4>
                                @endif

                            </div>
                            <div class="row">
                                <div class="col-md-12 paginate">
                                    {{$products->appends($_GET)->links()}}
                                </div>
                            </div>
                        @show
                    </div>
                </div>
            </div>
        </section>
        <!--/ End Product Style 1  -->
    </form>
    <!-- Modal -->
    <x-modal-product/>
{{--    @if($products)--}}
{{--        @foreach($products as $key=>$product)--}}
{{--            <div class="modal fade" id="{{$product->id}}" tabindex="-1" role="dialog">--}}
{{--                <div class="modal-dialog" role="document">--}}
{{--                    <div class="modal-content">--}}
{{--                        <div class="modal-header">--}}
{{--                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>--}}
{{--                        </div>--}}
{{--                        <div class="modal-body">--}}
{{--                            <div class="row no-gutters">--}}
{{--                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">--}}
{{--                                    <!-- Product Slider -->--}}
{{--                                    <div class="product-gallery">--}}
{{--                                        <div class="quickview-slider-active" style="direction: ltr">--}}
{{--                                            @php--}}
{{--                                                $photo=explode(',',$product->photo);--}}
{{--                                            // dd($photo);--}}
{{--                                            @endphp--}}
{{--                                            @foreach($photo as $data)--}}
{{--                                                <div class="single-slider">--}}
{{--                                                    <img src="{{$data}}" alt="{{$data}}">--}}
{{--                                                </div>--}}
{{--                                            @endforeach--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <!-- End Product slider -->--}}
{{--                                </div>--}}
{{--                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">--}}
{{--                                    <div class="quickview-content">--}}
{{--                                        <h2>{{$product->title}}</h2>--}}
{{--                                        <div class="quickview-ratting-review">--}}
{{--                                            <div class="quickview-ratting-wrap">--}}
{{--                                                <div class="quickview-ratting">--}}
{{--                                                    @php--}}
{{--                                                        $rate=DB::table('product_reviews')->where('product_id',$product->id)->avg('rate');--}}
{{--                                                        $rate_count=DB::table('product_reviews')->where('product_id',$product->id)->count();--}}
{{--                                                    @endphp--}}
{{--                                                    @for($i=1; $i<=5; $i++)--}}
{{--                                                        @if($rate>=$i)--}}
{{--                                                            <i class="yellow fa fa-star"></i>--}}
{{--                                                        @else--}}
{{--                                                            <i class="fa fa-star"></i>--}}
{{--                                                        @endif--}}
{{--                                                    @endfor--}}
{{--                                                </div>--}}
{{--                                                <a href="#"> ({{$rate_count}} {{__('customers review')}})</a>--}}
{{--                                            </div>--}}
{{--                                            <div class="quickview-stock">--}}
{{--                                                @if($product->stock >0)--}}
{{--                                                    <span><i class="fa fa-check-circle-o"></i> {{$product->stock}} {{__('in stock')}}</span>--}}
{{--                                                @else--}}
{{--                                                    <span><i class="fa fa-times-circle-o text-danger"></i> {{$product->stock}} {{__('out stock')}}</span>--}}
{{--                                                @endif--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        @php--}}
{{--                                            $after_discount=($product->price-($product->price*$product->discount)/100);--}}
{{--                                        @endphp--}}
{{--                                        <h3><small><del class="text-muted">${{number_format($product->price,2)}}</del></small>    ${{number_format($after_discount,2)}}  </h3>--}}
{{--                                        <div class="quickview-peragraph">--}}
{{--                                            <p>{!! html_entity_decode($product->summary) !!}</p>--}}
{{--                                        </div>--}}
{{--                                        @if($product->size)--}}
{{--                                            <div class="size">--}}
{{--                                                <h4>Size</h4>--}}
{{--                                                <ul class="d-flex">--}}
{{--                                                    @php--}}
{{--                                                        $sizes=explode(',',$product->size);--}}
{{--                                                        // dd($sizes);--}}
{{--                                                    @endphp--}}
{{--                                                    @foreach($sizes as $size)--}}
{{--                                                        <li><a href="#" class="one">{{$size}}</a></li>--}}
{{--                                                    @endforeach--}}
{{--                                                </ul>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                        <form action="{{route('single-add-to-cart')}}" method="POST">--}}
{{--                                            @csrf--}}
{{--                                            <div class="quantity">--}}
{{--                                                <!-- Input Order -->--}}
{{--                                                <div class="input-group">--}}
{{--                                                    <div class="button minus">--}}
{{--                                                        <button type="button" class="btn btn-primary btn-number" disabled="disabled" data-type="minus" data-field="quant[1]">--}}
{{--                                                            <i class="ti-minus"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                    <input type="hidden" name="slug" value="{{$product->slug}}">--}}
{{--                                                    <input type="text" name="quant[1]" class="input-number"  data-min="1" data-max="1000" value="1">--}}
{{--                                                    <div class="button plus">--}}
{{--                                                        <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[1]">--}}
{{--                                                            <i class="ti-plus"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                                <!--/ End Input Order -->--}}
{{--                                            </div>--}}
{{--                                            <div class="add-to-cart">--}}
{{--                                                <button type="submit" class="btn">Add to cart</button>--}}
{{--                                                <a href="{{route('add-to-wishlist',$product->slug)}}" class="btn min"><i class="ti-heart"></i></a>--}}
{{--                                            </div>--}}
{{--                                        </form>--}}
{{--                                        <div class="default-social">--}}
{{--                                            <!-- ShareThis BEGIN --><div class="sharethis-inline-share-buttons"></div><!-- ShareThis END -->--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        @endforeach--}}
{{--    @endif--}}
    <!-- Modal end -->
@endsection
@push ('styles')
    <style>
        .pagination{
            display:inline-flex;
        }
        .filter_button{
            /* height:20px; */
            text-align: center;
            background:#F7941D;
            padding:8px 16px;
            margin-top:10px;
            color: white;
        }
    </style>
@endpush
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        $(document).ready(function(){
            /*----------------------------------------------------*/
            /*  Jquery Ui slider js
            /*----------------------------------------------------*/
            if ($("#slider-range").length > 0) {
                const max_value = parseInt( $("#slider-range").data('max') ) || 500;
                const min_value = parseInt($("#slider-range").data('min')) || 0;
                const currency = $("#slider-range").data('currency') || '';
                let price_range = min_value+'-'+max_value;
                if($("#price_range").length > 0 && $("#price_range").val()){
                    price_range = $("#price_range").val().trim();
                }

                let price = price_range.split('-');
                $("#slider-range").slider({
                    range: true,
                    min: min_value,
                    max: max_value,
                    values: price,
                    slide: function (event, ui) {
                        $("#amount").val(currency + ui.values[0] + " -  "+currency+ ui.values[1]);
                        $("#price_range").val(ui.values[0] + "-" + ui.values[1]);
                    }
                });
            }
            if ($("#amount").length > 0) {
                const m_currency = $("#slider-range").data('currency') || '';
                $("#amount").val(m_currency + $("#slider-range").slider("values", 0) +
                    "  -  "+m_currency + $("#slider-range").slider("values", 1));
            }
        })
    </script>

@endpush

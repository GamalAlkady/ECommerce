<div class="modal fade" id="productModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>
            </div>
            <div class="modal-body">
                @if(!auth()->check())
                    <x-alert type="warning" message="You can't add to card before sign in." noHide="true" />
                @endif
                <div class="row no-gutters">
                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <!-- Product Slider -->
                        <div class="product-gallery" style="direction: ltr">
{{--                            <div class="quickview-slider-active product-photos">--}}
                            <div id="owl-carousel" class="owl-carousel product-photos" >
                            </div>
                        </div>
                        <!-- End Product slider -->
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <div class="quickview-content">
                            <h2 class="product-title"></h2>
                            <div class="quickview-ratting-review">
                                <div class="quickview-ratting-wrap">
                                    <div class="quickview-ratting">
                                        {{-- <i class="yellow fa fa-star"></i>
                                        <i class="yellow fa fa-star"></i>
                                        <i class="yellow fa fa-star"></i>
                                        <i class="yellow fa fa-star"></i>
                                        <i class="fa fa-star"></i> --}}
{{--                                        @php--}}
{{--                                            $rate=DB::table('product_reviews')->where('product_id',$product->id)->avg('rate');--}}
{{--                                            $rate_count=DB::table('product_reviews')->where('product_id',$product->id)->count();--}}
{{--                                        @endphp--}}
{{--                                        @for($i=1; $i<=5; $i++)--}}
{{--                                            @if($rate>=$i)--}}
{{--                                                <i class="yellow fa fa-star"></i>--}}
{{--                                            @else--}}
{{--                                                <i class="fa fa-star"></i>--}}
{{--                                            @endif--}}
{{--                                        @endfor--}}
                                    </div>
                                    <a href="#" class="rate-count"></a>
                                </div>
                                <div class="quickview-stock">
{{--                                    @if($product->stock >0)--}}
{{--                                        <span><i class="fa fa-check-circle-o"></i> </span>--}}
{{--                                    @else--}}
{{--                                        <span><i class="fa fa-times-circle-o text-danger"></i> {{$product->stock}} out stock</span>--}}
{{--                                    @endif--}}
                                </div>
                            </div>
                            <div class="product-price"></div>
{{--                            @php--}}
{{--                                $after_discount=($product->price-($product->price*$product->discount)/100);--}}
{{--                            @endphp--}}
{{--                            <h3><small><del class="text-muted">${{number_format(100.5,2)}}</del></small>    ${{number_format(10,2)}}  </h3>--}}
{{--                            <h3><small><del class="text-muted">${{number_format($product->price,2)}}</del></small>    ${{number_format($after_discount,2)}}  </h3>--}}
                            <div class="quickview-peragraph">
{{--                                <p>{!! html_entity_decode('$product->summary') !!}</p>--}}
                            </div>

                            <div class="my-1 items"></div>
                            <form action="{{route('single-add-to-cart')}}" method="POST" class="mt-2">
                                @csrf
                                <div class="quantity">
                                    <!-- Input Order -->
                                    <div class="input-group mx-1">
                                        <div class="button minus">
                                            <button type="button" class="btn btn-primary btn-number" disabled="disabled" data-type="minus" data-field="quant[1]">
                                                <i class="ti-minus"></i>
                                            </button>
                                        </div>
                                        <input type="hidden" name="slug" value="">
                                        <input type="text" name="quant[1]" class="input-number"  data-min="1" data-max="1000" value="1">
                                        <div class="button plus">
                                            <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[1]">
                                                <i class="ti-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!--/ End Input Order -->
                                </div>
                                <div class="add-to-cart">
                                    <button type="submit" class="btn">{{__('Add to cart')}}</button>
                                    <a href="{{route('add-to-wishlist','$product->slug')}}" class="btn min"><i class="ti-heart"></i></a>
                                </div>
                            </form>
                            <div class="default-social">
                                <!-- ShareThis BEGIN --><div class="sharethis-inline-share-buttons"></div><!-- ShareThis END -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .owl-nav{
            display: flex;
            justify-content: space-between;
            height: 50px;
        }
        .owl-nav .owl-prev,.owl-nav .owl-next{
            padding: 0.2rem;
            margin-right: 5px;
            margin-left: 5px;
            background: black !important;
            opacity: 0.4 !important;
            color: white !important;
            width: 20px !important;
        }

        .item img{
            height: 500px;
        }
    </style>
@endpush
@push('scripts')
    <script>
        $('#productModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var productId=button.data('id');
            const product =products.find(p=>p.id==productId);
            var parent=$(button).parents('.single-product');
            var rate = $(parent).find('.rate').data('rate');
            var rateCount = $(parent).find('.rate-count').data('rate_count');

            console.log(product)
            var after_discount=(product.price-(product.price*product.discount)/100)

            // console.log(summary)


            var modal = $(this)
            modal.find('.product-title').text(product.title)
            modal.find('.quickview-ratting').html(createRate(rate));
            modal.find('.rate-count').text(`(${rateCount} {!! __('customer review') !!})`);
            modal.find('.quickview-stock').html(getStockMessage(product.stock));
            modal.find('.product-price').html(` <h3><small><del class="text-muted">${product.price}</del></small>    ${after_discount}  </h3>`);
            modal.find('.quickview-peragraph').html(`<p>${product.summary}</p>`);
            if(product.size!='') modal.find('.items').html(createCheckBoxes({{\Illuminate\Support\Js::From(__('Sizes'))}},'size',product.size.split(',')));
            modal.find('input [name="slug"]').val();
            modal.find('input[name=slug]').val(product.slug)
            // console.log(modal.find('input[name=slug]').val())

            $("#owl-carousel").owlCarousel({
                rtl:(document.documentElement.dir==='rtl'),
                items:1,
                autoplay:true,
                autoplayTimeout:5000,
                smartSpeed: 200,
                autoplayHoverPause:true,
                nav:true,
                loop:true,
                merge:true,
                dots:false,
                autoHeight:true,
                navText: ['<i class=" ti-arrow-left"></i>', '<i class=" ti-arrow-right"></i>'],
            });
            // owl.owlCarousel();
            var photos = product.photo;
            photos=photos.split(',');
            var html = createSliders(photos);
            $('#owl-carousel').trigger('replace.owl.carousel', html).trigger('refresh.owl.carousel');
        })

        function createSliders(imgs){
            let els='';
            for(let img of imgs){
                els+=`<div class="item">
                        <img src="${img}" alt="${img}">
                   </div>`;
            }
            return els;
        }

        function createRate(rate){
            let el='';
            for(let i=1;i<=5;i++){
                if(rate>=i)
                    el+=`<i class="yellow fa fa-star"></i>`;
                else
                    el+=`<i class="fa fa-star"></i>`;
            }
            return el;
        }

        function getStockMessage(stock){
            if (stock>0)
                return `<span><i class="fa fa-check-circle-o"></i> ${stock} {!! __('in stock') !!} </span>`
            else
                return `<span><i class="fa fa-times-circle-o text-danger"></i> ${stock} {!! __('out stock') !!}</span>`;
        }

        function createCheckBoxes(title,name,items){
            let checkboxes=`<div class="form-group d-flex">
                          <label>${title}</label>
                            <div class="d-flex mx-2">`;
            for(let item of items){
                checkboxes+=`  <div class="mx-1">
                            <label>${item}</label>
                            <input name="${name}[]" value="${item}" type="checkbox" >
                           </div>`;
            }

            checkboxes+=`</div> </div>`;
            return checkboxes;
        }
    </script>
@endpush

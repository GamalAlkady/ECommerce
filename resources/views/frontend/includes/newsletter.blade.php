
<!-- Start Shop Newsletter  -->
<section class="shop-newsletter section">
    <div class="container">
        <div class="inner-top">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-12">
                    <!-- Start Newsletter Inner -->
                    <div class="inner">
                        <h4>{{__('Newsletter')}}</h4>
{{--                        <p>{!! html_entity_decode('Subscribe to our newsletter and get <span>10%</span> off your first purchase') !!}</p>--}}
                        <p>{!! html_entity_decode(__('Subscribe to our newsletter and get :disCount off your first purchase',['disCount'=>'<span>10%</span>'])) !!}</p>
                        <form action="{{route('subscribe')}}" method="post" class="newsletter-inner">
                            @csrf
                            <input name="email" placeholder="{{__('Your email address')}}" required="" type="email">
                            <button class="btn" type="submit">{{__('Subscribe')}}</button>
                        </form>
                    </div>
                    <!-- End Newsletter Inner -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Shop Newsletter -->

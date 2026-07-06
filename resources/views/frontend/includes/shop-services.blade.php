<section class="shop-services section home">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12">
                <!-- Start Single Service -->
                <div class="single-service">
                    <i class="ti-rocket"></i>
                    <h4>{{__('Free shipping')}}</h4>
                    <p>{{__('Orders over :Price',['Price'=>"50000 ريال"])}}</p>
                </div>
                <!-- End Single Service -->
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <!-- Start Single Service -->
                <div class="single-service">
                    <i class="ti-reload"></i>
                    <h4>{{__('Free Return')}}</h4>
                    <?php $days=settings('returnProductDuring',1);//TODO: add returnProductDuring to settings ?>
                    <p>{{trans_choice('Within :days days',$days,['days'=>$days])}}</p>
                </div>
                <!-- End Single Service -->
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <!-- Start Single Service -->
                <div class="single-service">
                    <i class="ti-lock"></i>
                    <h4>{{__('Secure Payment')}}</h4>
                    <p>{{__('100% secure payment')}}</p>
                </div>
                <!-- End Single Service -->
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <!-- Start Single Service -->
                <div class="single-service">
                    <i class="ti-tag"></i>
                    <h4>{{__('Best Prices')}}</h4>
                    <p>{{__('Guaranteed price')}}</p>
                </div>
                <!-- End Single Service -->
            </div>
        </div>
    </div>
</section>

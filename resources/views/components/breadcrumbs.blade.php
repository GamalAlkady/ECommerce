<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="bread-inner">
                    <ul class="bread-list">
                        <li><a class="breadcrumbs-arrow" href="{{route('home')}}">{{__('Home')}}
                                <i class="ti-arrow-left"></i>
                                <i class="ti-arrow-right"></i>
                            </a></li>

                        @isset($secondPage)
                            <li><a class="breadcrumbs-arrow" href="{{route($secondPage[0])}}">{{__($secondPage[1])}}
                                    <i class="ti-arrow-left"></i>
                                    <i class="ti-arrow-right"></i>
                                </a>
                            </li>
                        @endisset
                        <li class="active"><a href="javascript:void(0);">{{__($title)}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        html[dir=ltr] .breadcrumbs-arrow .ti-arrow-left{
            display: none;
        }

        html[dir=rtl] .breadcrumbs-arrow .ti-arrow-right{
            display: none;
        }
    </style>
@endpush

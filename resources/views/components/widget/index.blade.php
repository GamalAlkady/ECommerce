<div class="single-widget category">
    <h3 class="title">{{__($title)}}</h3>
    <ul class="categor-list">
        @if($menu)
            <li>
            @foreach($menu as $menu_info)
                    <li><a href="{{route($route)}}?{{$name}}={{$menu_info->slug}}">{{$menu_info->title}}</a>
                        @if(isset($child) and $menu_info->{$child}->count()>0)
                        <ul class="mx-1">
                            @foreach($menu_info->{$child} as $sub_menu)
                                <li>
                                    <a href="{{route($childRoute)}}?{{$nameChild .'='.$sub_menu->slug}}">{{$sub_menu->title}}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    </li>
{{--                @else--}}
{{--                    <li><a href="{{route($route,$menu_info->slug)}}">{{$menu_info->title}}</a></li>--}}
                    @endforeach
                    </li>
                @endif
                {{-- @foreach(Helper::productCategoryList('products') as $cat)
                    @if($cat->is_parent==1)
                        <li><a href="{{route('product-cat',$cat->slug)}}">{{$cat->title}}</a></li>
                    @endif
                @endforeach --}}
    </ul>
</div>

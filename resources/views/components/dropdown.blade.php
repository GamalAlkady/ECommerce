@props(['name','title','menu','route','itemId'=>'slug','itemText'=>'title',
    'child','routeChild','childId'=>'slug','childText'=>'title'
])
<a href="javascript:void(0);">{{__($title)}}<i class="ti-angle-down"></i></a>
<ul class="dropdown border-0 shadow">
    @foreach($menu as $item)
        <li><a href="{{$route}}?{{$name}}={{ $item->{$itemId} }}">{{ $item->{$itemText} }}</a>
        @if(isset($child) and $item->{$child}->count()>0)
            <ul class="dropdown sub-dropdown border-0 shadow">
                @foreach($item->{$child} as $sub_item)
                    <li><a href="{{$routeChild}}?{{$name}}={{ $sub_item->{$childId} }}">{{$sub_item->{$childText} }}</a></li>
                @endforeach
            </ul>
        @endif
        </li>
    @endforeach
</ul>

<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
    {{$available_locales[$current_locale]}}
</a>
<div class="dropdown-menu dropdown-menu-{{$current_locale=='en'?'right':'left'}} shadow animated--grow-in"
     aria-labelledby="langDropdown"
>
    @foreach($available_locales as $available_locale=>$locale_name)
        @if($available_locale === $current_locale)
            <span class="dropdown-item   active">{{ $locale_name }}</span>
        @else
            <a class="dropdown-item"
               href="{{route('switch-language',$available_locale)}}"
            >
                <span>{{ $locale_name }}</span>
            </a>
        @endif
    @endforeach
</div>

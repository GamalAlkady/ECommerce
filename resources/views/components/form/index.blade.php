<form method="post" action="{{$route}}">
    {{--{{csrf_field()}}--}}
    @csrf
    @isset($method)
        @method($method)
    @endisset

    {{$slot}}

    @if(isset($actions))
        <div {{$actions->attributes->class(['form-group mb-3'])}}>
            {{$actions}}
        </div>
    @elseif (isset($method))
        <div @class([isset($classActions)?'form-group '.$classActions:'form-group mb-3]) >
            @php $label=in_array($method,["PUT","PATCH"])?'Update':(($method=='DELETE')?'Delete':'Save') @endphp
            @php $cls=in_array($method,["PUT","PATCH"])?'primary':(($method=='DELETE')?'danger':'success') @endphp
            <x-button type="submit" :label="$label" class="btn-{{$cls}}"/>
        </div>
    @else(!isset($actions) )
        <div @class([isset($classActions)?'form-group '.$classActions:'form-group mb-3 d-flex justify-content-around']) >
            <x-button type="submit" label="Save" class="btn-success"/>
            <x-button type="reset" label="reset" class="btn-warning text-black-50"/>
        </div>
    @endif

</form>

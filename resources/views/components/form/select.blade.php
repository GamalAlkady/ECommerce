@props(['disabled'=>false])
<x-form.input-group :name="$name" label="{{($label??$name)}}"
                    required="{{$required ?? ($attributes->has('req') or $attributes->has('required'))}}"
                    class="{{$attributes->get('groupClass')}}"
                    id="{{$attributes->get('groupId')}}"
>
    @php
        $isMultiple = ($attributes->has('multiple') or isset($multiple));
        $otherValue=$attributes->get('other-value')??'';
    @endphp

    <select
        name="{{$isMultiple?$name.'[]':$name}}"
        id="{{$name}}"
        {{$attributes->except('disabled')->merge(['class'=>'form-control'])}}
        @if($isMultiple) multiple data-live-search="true" @endif
        @isset($style) style="{{ $style }}"@endisset
        @disabled($disabled)
    >
{{--        {{$nullOption}}--}}
        @if(count($options)>0 and isset($firstOption))
            <option value="">{{trans($firstOption)}}</option>
        @endif
        @if(count($options)==0)
            <option value="">{{trans("No $label")}}</option>
        @elseif($options instanceOf \Illuminate\Database\Eloquent\Collection)
            @foreach($options as $option)
                <option value="{{$option[$valueOption]}}{{empty($otherValue)?'':','.$option[$otherValue]}}"
                        @selected(in_array($option[$valueOption],Arr::wrap(old($name,$selected))))>
                    @if($attributes->has('trans') or isset($trans))
                        {{__(ucfirst($option[$labelOption]))}}
                    @else
                        {{ucfirst($option[$labelOption])}}
                    @endif
                </option>
            @endforeach
        @elseif(Arr::isAssoc($options))
            @foreach($options as $key=>$val)
                <option value="{{$key}}" @selected($key==old($name,$selected))>
                    @if($attributes->has('trans') or isset($trans))
                        {{__(ucfirst($val))}}
                    @else
                        {{ucfirst($val)}}
                    @endif
                </option>
            @endforeach
        @else
            @foreach($options as $val)
                <option value="{{$val}}" @isset($selected) @selected($val==old($name,$selected)) @endisset>
                    @if($attributes->has('trans') or isset($trans))
                        {{__(ucfirst($val))}}
                    @else
                        {{ucfirst($val)}}
                    @endif
                </option>
            @endforeach
        @endif
    </select>

</x-form.input-group>

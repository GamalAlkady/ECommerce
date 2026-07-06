@props([
'name','label','required','disabled'=>'0'
])

<x-form.input-group name="{{$attributes->get('custom-name')??$name}}"
                    label="{{(!empty($label)?$label:$name)}}"
                    required="{{$required ?? $attributes->has('req')}}">
        <input
            {{$attributes->only(['class','id','type'])
                ->merge(['class'=>'form-control','id'=>$name,'type'=>'text'])}}
            name="{{$name}}"
            placeholder="{{__($placeHolder?? "Enter ".ucfirst((!empty($label)?$label:$name)))}}"
            value="{{old($attributes->get('custom-name')??$name,$value??null)}}"
            @disabled($disabled)
            @isset($min) min="{{ $min }}" @endisset
            @isset($max) max="{{ $max }}"@endisset
            @isset($maxLength) maxlength="{{ $maxLength }}"@endisset
        >

</x-form.input-group>

@props([
'name','label','req','required',
'mergeFields'=>[],
])

<x-form.input-group name="{{$attributes->get('custom-name')??$name}}"
                    label="{{(empty($label)?$name:$label)}}"
                    required="{{$required ?? ($attributes->has('req'))}}">
        <input
            {{$attributes->merge(['class'=>'form-control auto-complete','id'=>$name,'type'=>'text'])}}
            name="{{$name}}"
            placeholder="{{__($placeHolder?? "Enter ".ucfirst((empty($label)?$name:$label)))}}"
            value="{{old($attributes->get('custom-name')??$name,$value??null)}}"
            @isset($min) min="{{ $min }}" @endisset
            @isset($max) max="{{ $max }}" @endisset
            @isset($maxLength) maxlength="{{ $maxLength }}"@endisset
        >
    <script>
        mergeFields={{\Illuminate\Support\Js::from($mergeFields)}}
    </script>
</x-form.input-group>

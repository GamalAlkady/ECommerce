@php extract($fields) @endphp

@php
        $required = str_contains($rules, 'required');
        //$rules = isset($rules)?explode('|',$rules):[] ;
@endphp
{{--@php $field = isset($field)?$field:$type ;@endphp--}}

@php
    $arr['value']=old($name,\settings($name));

    if ($type=='select')
        $arr['selected']=old($name,settings($name))
@endphp


{{--@include("components.form.$field",$arr)--}}
@includeFirst(["components.form.$type","components.form.input"],$arr)


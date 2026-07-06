<x-form.input-group :name="$name" label="{{(empty($label)?$name:$label)}}"
                    required="{{$required ?? ($attributes->has('req') or $attributes->has('required'))}}">
    <textarea
        id="{{$name}}" name="{{$name}}"
        class="form-control {{isset($class)?$class:''}}"
        @isset($row) rows="{{$row}}" @endisset
        @isset($cols) cols="{{$cols}}"@endisset>
        {!! html_entity_decode(old($name,$value??null)) !!}
    </textarea>
</x-form.input-group>

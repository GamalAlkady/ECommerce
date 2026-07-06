<x-form.input-group :name="$name" label="{{(empty($label)?$name:$label)}}"  label="{{($label??$name)}}"
                    required="{{$required ?? $attributes->has('req')}}">
<div class="checkbox">
        @foreach($options as $option)
            <div>
                @php
                    $checkbox_value = Arr::get($option, 'value', $option, []);
                    $checkbox_label = Arr::get($option, 'label', $option, []);
                    $current_value = old($name, \settings($name, []));
                @endphp
                <label>
                    <input
                        @if( in_array($checkbox_value, $current_value)) checked @endif
                        name="{{ $name }}[]"
                        value="{{ $checkbox_value }}"
                       @isset($class) class="{{$class}}" @endisset
                        type="checkbox">
                    {{ $checkbox_label }}
                </label>
            </div>
        @endforeach
    </div>
</x-form.input-group>

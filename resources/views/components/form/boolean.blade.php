<x-form.input-group :name="$name" label="{{(empty($label)?$name:$label)}}"
                    required="{{$required ?? ($attributes->has('req') or $attributes->has('required'))}}">

    <div class="form-check form-check-inline">
        <label class="form-check-label">
            <input class="form-check-input"
                   id="{{ $name }}"
                   type="radio"
                   name="{{ $name }}"
                   value="{{ $true_value }}"
                  @isset($checked) @checked($checked==$true_value)) @endisset>
            {{ $true_label??'Yes' }}
        </label>
    </div>
    <div class="form-check form-check-inline">
        <label class="form-check-label">
            <input class="form-check-input"
                   type="radio"
                   name="{{ $name }}"
                   value="{{ $false_value }}"
                   @isset($checked) @checked($checked==$false_value)) @endisset>
            {{ $false_label??"No" }}
        </label>
    </div>
</x-form.input-group>

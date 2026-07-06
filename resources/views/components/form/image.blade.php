<x-form.input-group :name="$name" label="{{(empty($label)?$name:$label)}}"
                    required="{{$required ?? ($attributes->has('req') or $attributes->has('required'))}}">
<div class="input-group">
            <span class="input-group-btn">
                <a id="{{$name}}" data-input="thumbnail-{{$name}}" data-preview="holder-{{$name}}" class="btn btn-primary text-white">
                <i class="fa fa-picture-o"></i> {{__('Choose')}}
                </a>
            </span>
        <input id="thumbnail-{{$name}}" class="form-control" type="text" name="{{$name}}"
               value="{{old($name,$value??null)}}"
        />
    </div>
    <div id="holder-{{$name}}" style="margin-top:15px;max-height:100px;">
        @if(old($name,$value??null))
            <img src="{{old($name,$value??null)}}" style="height: 5rem;">
        @endif
    </div>
</x-form.input-group>

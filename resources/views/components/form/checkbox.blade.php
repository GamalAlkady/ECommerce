<div class="form-group {{ $errors->has($name) ? ' has-error' : '' }}">
    <div class="checkbox">
        <label class="mx-3">{{ __($label??ucfirst($name)) }}</label>
            <input
                name="{{ $name }}" id="{{$name}}"
                value="{{ $value??1}}" type="checkbox" @checked(old($name,$checked??0)) />
        <br/>
        @error($name)
        <span class="text-danger">{{$message}}</span>
        @enderror
    </div>
</div>

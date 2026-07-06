<div {{$attributes->class(['form-group','has-error'=>$errors->has($name)])}}>
    <label for="{{$name}}" class="col-form-label">{{(__(ucfirst($label)))}} {!!html_entity_decode($isRequired()) !!} </label>

    {{ $slot }}

    @error($name)
    <span class="text-danger">{{$message}}</span>
    @enderror
{{--    @include('app_settings::fields._hint')--}}
</div>

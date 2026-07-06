@if (isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            {{ $error }} <br>
        @endforeach
    </div>
@endif

@if($success = session('success'))
    <x-alert type="success" :message="$success"/>
{{--    <div class="alert alert-success">--}}
{{--        {{ $status }}--}}
{{--    </div>--}}
@endif

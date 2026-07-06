@extends('backend.layouts.master')

@section('main-content')
    <div class="card">
        <x-flash/>
        <div class="card-body">
{{--            <form method="post" action="{{route('settings.update')}}">--}}
{{--                {!! csrf_field() !!}--}}
                @foreach(config('app_settings',[]) as $section => $fields)
                    <x-form route="{{route('settings.update')}}">
                        <div class="card">
                            <h5 class="card-header">
                                <i class="{{ Arr::get($fields, 'icon', 'glyphicon glyphicon-flash') }}"></i>
                                {{ __($fields['title']) }}
                            </h5>
                            {{--                            <div class="card-body pb-0">--}}
                            {{--                                <p class="text-muted">{{ __($fields['descriptions']) }}</p>--}}
                            {{--                            </div>--}}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-11  col-md-offset-2">

                                        @foreach($fields['elements'] as $field)
                                            @php
                                                if($field['type']=='image'){
                                                    $lfms[]=$field['name'];
                                                }
                                            @endphp

                                            <x-form.field_settings :fields="$field"/>

                                            {{--                                                    @includeIf('setting.fields.' . $field['type'] )--}}
                                        @endforeach

                                    </div>
                                </div>
                            <!-- end panel for {{ $fields['title'] }} -->
                            </div>
                        </div>

                        <x-slot:actions>
                            <div class="row m-b-md">
                                <div class="col-md-12">
                                    <x-button type="submit" label="Save Settings" class="btn-primary"/>
                                </div>
                            </div>
                        </x-slot:actions>
                    </x-form>
                @endforeach
{{--            </form>--}}
        </div>
    </div>
@endsection


@push('styles')
    <link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css"/>

@endpush
@push('scripts')
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

    <script>

        const lfms = {{ Illuminate\Support\Js::from($lfms ?? []) }};
        for (let i = 0; i < lfms.length; i++) {
            $(`#${lfms[i]}`).filemanager('image');
        }
        $(document).ready(function () {
            $('#summary').summernote({
                placeholder: "Write short description.....",
                tabsize: 2,
                height: 150
            });
        });

        $(document).ready(function () {
            $('.quote').summernote({
                placeholder: "Write short Quote.....",
                tabsize: 2,
                height: 100
            });
        });
        $(document).ready(function () {
            $('#description').summernote({
                placeholder: "Write detail description.....",
                tabsize: 2,
                height: 150
            });
        });
    </script>
@endpush

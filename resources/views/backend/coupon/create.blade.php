@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($coupon)?'Edit':'Add').' Coupon')}}</h5>
    <div class="card-body">
        <x-form :route="isset($coupon)?route('coupon.update',$coupon):route('coupon.store')" :method="isset($coupon)?'PATCH':null">
            <x-form.input name="code" label="Coupon Code" value="{{$coupon->code??null}}" req/>

            <x-form.select name="type" :options="['fixed','percent']" selected="{{$coupon->type??null}}" trans />
            <x-form.input name="value" type="number" label="Value" value="{{$coupon->value??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$coupon->status??0}}" trans />

{{--        <div class="form-group">--}}
{{--            <label for="type" class="col-form-label">Type <span class="text-danger">*</span></label>--}}
{{--            <select name="type" class="form-control">--}}
{{--                <option value="fixed">Fixed</option>--}}
{{--                <option value="percent">Percent</option>--}}
{{--            </select>--}}
{{--            @error('type')--}}
{{--            <span class="text-danger">{{$message}}</span>--}}
{{--            @enderror--}}
{{--        </div>--}}

{{--        <div class="form-group">--}}
{{--            <label for="inputTitle" class="col-form-label">Value <span class="text-danger">*</span></label>--}}
{{--            <input id="inputTitle" type="number" name="value" placeholder="Enter Coupon value"  value="{{old('value')}}" class="form-control">--}}
{{--            @error('value')--}}
{{--            <span class="text-danger">{{$message}}</span>--}}
{{--            @enderror--}}
{{--        </div>--}}

        </x-form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
    $('#lfm').filemanager('image');

    $(document).ready(function() {
    $('#description').summernote({
      placeholder: "Write short description.....",
        tabsize: 2,
        height: 150
    });
    });
</script>
@endpush

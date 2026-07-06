@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($shipping)?'Edit':'Add').' Shipping')}}</h5>
    <div class="card-body">
        <x-form :route="isset($shipping)?route('shipping.update',$shipping):route('shipping.store')" :method="isset($shipping)?'PATCH':null">
            <x-form.input name="type" label="Type Or Place" value="{{$shipping->type??null}}" req/>
            <x-form.input name="price" label="Price" type="number" value="{{$shipping->price??null}}" req/>
            <x-form.select name="currency_id" :options="$currencies"
                           firstOption="--Select currency--"
                           selected="{{$shipping->currency_id??baseCurrency()}}" :disabled="true" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$shipping->status??0}}" trans />
        </x-form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
@endpush

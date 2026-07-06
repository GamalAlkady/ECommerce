@extends('backend.layouts.master')
@section('title','E-SHOP || Brand Create')
@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($brand)?'Edit':'Add').' Brand')}}</h5>
    <div class="card-body">
        <x-form :route="isset($brand)?route('brand.update',$brand):route('brand.store')" :method="isset($brand)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$brand->title??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$brand->status??0}}" trans />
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
@endpush
